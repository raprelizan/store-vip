<?php
// Lightweight feature test for order creation.
// Run: php tests/Feature/OrderCreationTest.php

require __DIR__ . '/../../app/Services/Env.php';
require __DIR__ . '/../../app/Services/Database.php';

use App\Services\Env;
use App\Services\Database;

Env::load(__DIR__ . '/../../.env');
$dbConfig = require __DIR__ . '/../../config/database.php';
$pdo = Database::connect($dbConfig);

$stmt = $pdo->prepare('INSERT INTO orders (product_id, full_name, phone, wilaya_id, delivery_price, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
$result = $stmt->execute([1, 'Test User', '0550000000', 1, 500, 1500, 'new']);

if ($result) {
    echo "Order creation test passed.\n";
    exit(0);
}

echo "Order creation test failed.\n";
exit(1);
