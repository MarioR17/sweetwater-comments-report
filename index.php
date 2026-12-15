<?php

require __DIR__ . '/db.php';

$pdo    = getDBConnection();
$count  = $pdo->query('SELECT COUNT(*) FROM sweetwater_test')->fetchColumn();

echo 'Rows in table: ' . (int) $count;
