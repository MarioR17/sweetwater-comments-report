<?php

/**
 * Finds the "Expected Ship Date" in given order's comment.
 *
 * Returns the date in MySQL DATETIME format ('YYYY-MM-DD 00:00:00'),
 * or null if the comment has no valid expected ship date.
 */
function extractShipDate(string $comment): ?string
{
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
