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

$sections = [
    'candy'     => ['title' => 'Candy',                    'comments' => $candyComments],
    'call'      => ['title' => "Call me / don't call me",  'comments' => $callComments],
    'referral'  => ['title' => 'Who referred me',          'comments' => $referralComments],
    'signature' => ['title' => 'Signature',                'comments' => $signatureComments],
    'misc'      => ['title' => 'Miscellaneous',            'comments' => $miscComments],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1: Comments Report</title>
    <style>
        nav { position: sticky; top: 0; background: white; padding: 8px 0; border-bottom: 1px solid #ccc; }
        nav a { margin-right: 16px; }
        h2 { scroll-margin-top: 48px; }
    </style>
</head>
<body>
    <p><a href="index.php">&larr; Home</a></p>

    <h1>Task 1: Comments Report</h1>

    <nav>
        <?php foreach ($sections as $id => $section): ?>
            <a href="#<?= $id ?>"><?= htmlspecialchars($section['title']) ?> (<?= count($section['comments']) ?>)</a>
        <?php endforeach; ?>
    </nav>

    <p>Total comments: <?= count($rows) ?></p>

    <?php foreach ($sections as $id => $section): ?>
        <h2 id="<?= $id ?>"><?= htmlspecialchars($section['title']) ?> (<?= count($section['comments']) ?>)</h2>

        <table border="1" cellpadding="4">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Comment</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($section['comments'] as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['orderid']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>
</body>
</html>
