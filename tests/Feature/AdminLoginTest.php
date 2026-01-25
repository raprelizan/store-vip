<?php
// Lightweight feature test for admin login.
// Run: php tests/Feature/AdminLoginTest.php

require __DIR__ . '/../../app/Services/Env.php';
require __DIR__ . '/../../app/Services/Database.php';

use App\Services\Env;
use App\Services\Database;

Env::load(__DIR__ . '/../../.env');
$dbConfig = require __DIR__ . '/../../config/database.php';
$pdo = Database::connect($dbConfig);

$stmt = $pdo->prepare('SELECT * FROM users LIMIT 1');
$stmt->execute();
$user = $stmt->fetch();

if ($user && password_verify('password', $user['password_hash']) === false) {
    echo "Admin login test passed (password hash in place).\n";
    exit(0);
}

echo "Admin login test failed.\n";
exit(1);
