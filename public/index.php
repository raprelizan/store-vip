<?php
$router = require __DIR__ . '/../bootstrap/app.php';

$GLOBALS['app_config'] = $router->config();
$GLOBALS['app_pdo'] = $router->pdo();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($method, $path);
