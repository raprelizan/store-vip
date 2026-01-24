<?php
[$config, $pdo] = require __DIR__ . '/../app/bootstrap.php';

require_once __DIR__ . '/../app/Controllers/StoreController.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';

use App\Controllers\StoreController;
use App\Controllers\AdminController;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$store = new StoreController($pdo);
$admin = new AdminController($pdo, $config);

if ($path === '/') {
    $store->home();
    return;
}

if ($path === '/products') {
    $store->products();
    return;
}

if ($path === '/product') {
    $store->product((int)($_GET['id'] ?? 0));
    return;
}

if ($path === '/order' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $store->order();
    return;
}

if ($path === '/success') {
    $store->success();
    return;
}

$adminPath = '/' . $config['admin_path'];

if ($path === $adminPath . '/login' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $admin->loginForm();
    return;
}

if ($path === $adminPath . '/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin->login();
    return;
}

if ($path === $adminPath . '/logout') {
    $admin->logout();
    return;
}

if ($path === $adminPath) {
    $admin->dashboard();
    return;
}

if ($path === $adminPath . '/orders') {
    $admin->orders();
    return;
}

if ($path === $adminPath . '/products') {
    $admin->products();
    return;
}

http_response_code(404);
echo 'Page not found.';
