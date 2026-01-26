<?php
$router = require __DIR__ . '/../bootstrap/app.php';

$GLOBALS['app_config'] = $router->config();
$GLOBALS['app_pdo'] = $router->pdo();

$settings = $GLOBALS['app_config']['settings'] ?? [];
try {
    $settingsRows = $GLOBALS['app_pdo']->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
    foreach ($settingsRows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Throwable $e) {
    // Settings table may not exist before installation completes.
}
$GLOBALS['app_config']['settings'] = $settings;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($method, $path);
