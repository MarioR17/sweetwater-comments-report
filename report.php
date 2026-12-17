<?php

require __DIR__ . '/db.php';

$pdo = getDBConnection();
$rows = $pdo->query('SELECT orderid, comments FROM sweetwater_test ORDER BY orderid')
            ->fetchAll();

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

    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Comment</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['orderid']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
