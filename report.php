<?php

require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

$pdo = getDBConnection();
$rows = $pdo->query('SELECT orderid, comments FROM sweetwater_test ORDER BY orderid')
            ->fetchAll();

$candyWords = ['candy', 'smarties', 'bit o honey', 'tootsie', 'taffy', 'taffys'];
$candyComments = [];

$callWords = [
    'call me', 'please call', 'plz call', 'call if', 'feel free to call',
    'do not call', "don't call", 'no calls', 'no phone call', 'no phone calls', 'any calls',
    'contact me', 'llámame', 'comunicarse',
];
$callComments = [];

$referralWords = [
    'referred', 'referral', 'told me about', 'recommendation', 'swears by',
    'heard about', 'heard of', 'sold me on', 'fan of your site', 'google',
    'googled', 'googling', 'reddit', 'on youtube', 'you tube', 'internet',
    'discord', 'magazine', 'searching',
];
$referralComments = [];

$signatureWords = ['signature', 'sign'];
$signatureComments = [];

$miscComments = [];

foreach ($rows as $row) {
    $matched = false;

    if (containsAnyWord($row['comments'], $candyWords)) {
        $candyComments[] = $row;
        $matched = true;
    }

    if (containsAnyWord($row['comments'], $callWords)) {
        $callComments[] = $row;
        $matched = true;
    }

    if (containsAnyWord($row['comments'], $referralWords)) {
        $referralComments[] = $row;
        $matched = true;
    }

    if (containsAnyWord($row['comments'], $signatureWords)) {
        $signatureComments[] = $row;
        $matched = true;
    }

    if (!$matched) {
        $miscComments[] = $row;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1: Comments Report</title>
</head>
<body>
    <h1>Task 1: Comments Report</h1>

    <p>Total comments: <?= count($rows) ?></p>

    <h2>Candy (<?= count($candyComments) ?>)</h2>

    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Comment</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($candyComments as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['orderid']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Call me / don't call me (<?= count($callComments) ?>)</h2>

    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Comment</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($callComments as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['orderid']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Who referred me (<?= count($referralComments) ?>)</h2>

    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Comment</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($referralComments as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['orderid']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Signature (<?= count($signatureComments) ?>)</h2>

    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Comment</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($signatureComments as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['orderid']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Miscellaneous (<?= count($miscComments) ?>)</h2>

    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Comment</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($miscComments as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['orderid']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
