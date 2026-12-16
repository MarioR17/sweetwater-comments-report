<?php

require __DIR__ . '/db.php';

$pdo = getDBConnection();
$rows = $pdo->query('SELECT orderid, comments, shipdate_expected FROM sweetwater_test ORDER BY orderid')
            ->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 2: Populating Expected Ship Dates</title>
</head>
<body>
    <h1>Task 2: Populating Expected Ship Dates</h1>

    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Comment</th>
                <th>shipdate_expected</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <?php
                    $shipDate = $row['shipdate_expected'] === '0000-00-00 00:00:00'
                           ? '(none)'
                           : $row['shipdate_expected'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['orderid']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                    <td><?= htmlspecialchars($shipDate) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
