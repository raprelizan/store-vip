<?php

use App\Http\Controllers\StoreController;
use App\Http\Middleware\EnsureInstalled;
use App\Http\Middleware\TrackVisitors;

$router->get('/', [StoreController::class, 'home'], [EnsureInstalled::class, TrackVisitors::class]);
$router->get('/products', [StoreController::class, 'products'], [EnsureInstalled::class, TrackVisitors::class]);
$router->get('/product', [StoreController::class, 'product'], [EnsureInstalled::class, TrackVisitors::class]);
$router->post('/order', [StoreController::class, 'order'], [EnsureInstalled::class]);
$router->get('/success', [StoreController::class, 'success'], [EnsureInstalled::class]);
$router->get('/page', [StoreController::class, 'page'], [EnsureInstalled::class]);
