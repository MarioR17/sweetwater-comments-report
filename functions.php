<?php

/**
 * Finds the "Expected Ship Date" in given order's comment.
 *
 * Returns the date in MySQL DATETIME format ('YYYY-MM-DD 00:00:00'),
 * or null if the comment has no valid expected ship date.
 */
function extractShipDate(string $comment): ?string
{
    // Find "Expected Ship Date:" and capture the M/D/YY or MM/DD/YY date right after it
    $pattern = '#Expected Ship Date:\s*(\d{1,2})/(\d{1,2})/(\d{2})\b#';

    if (!preg_match($pattern, $comment, $matches)) {
        return null;
    }

    $month = (int) $matches[1];
    $day   = (int) $matches[2];
    $year  = 2000 + (int) $matches[3];

    if (!checkdate($month, $day, $year)) {
        return null;
    }

    return sprintf('%04d-%02d-%02d 00:00:00', $year, $month, $day);
}

/**
 * Fills shipdate_expected for every order whose comment contains a valid
 * expected ship date. All updates run in a single transaction.
 *
 * Returns counts of rows: 'updated', 'noDate', and 'unreadable'.
 */
function populateShipDates(PDO $pdo): array
{
    $rows   = $pdo->query('SELECT orderid, comments FROM sweetwater_test')->fetchAll();
    $update = $pdo->prepare('UPDATE sweetwater_test SET shipdate_expected = ? WHERE orderid = ?');

    $counts = ['updated' => 0, 'noDate' => 0, 'unreadable' => 0];

    $pdo->beginTransaction();

    try {
        foreach ($rows as $row) {
            if (!str_contains($row['comments'], 'Expected Ship Date:')) {
                $counts['noDate']++;
                continue;
            }

            $shipDate = extractShipDate($row['comments']);

            if ($shipDate === null) {
                $counts['unreadable']++;
                continue;
            }

            $update->execute([$shipDate, $row['orderid']]);
            $counts['updated']++;
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    return $counts;
}

/**
 * Returns true if the text contains any of the words or phrases, as whole words.
 * Not case-sensitive.
 */
function containsAnyWord(string $text, array $words): bool
{
    foreach ($words as $word) {
        // Whole-word match, so "sign" doesn't match "designed"
        if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $text)) {
            return true;
        }
    }

    return false;
}
