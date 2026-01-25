<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ScriptController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Middleware\EnsureInstalled;
use App\Http\Middleware\EnsureAdmin;

$router->get('/admin/login', [AuthController::class, 'showLogin'], [EnsureInstalled::class]);
$router->post('/admin/login', [AuthController::class, 'login'], [EnsureInstalled::class]);
$router->get('/admin/logout', [AuthController::class, 'logout'], [EnsureInstalled::class]);

$router->get('/admin', [DashboardController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/orders', [OrderController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/orders/show', [OrderController::class, 'show'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/orders/print', [OrderController::class, 'print'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/orders/status', [OrderController::class, 'updateStatus'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/products', [ProductController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/products/create', [ProductController::class, 'create'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/products/edit', [ProductController::class, 'edit'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/products/store', [ProductController::class, 'store'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/products/update', [ProductController::class, 'update'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/categories', [CategoryController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/categories/create', [CategoryController::class, 'create'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/categories/edit', [CategoryController::class, 'edit'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/categories/store', [CategoryController::class, 'store'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/categories/update', [CategoryController::class, 'update'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/pages', [PageController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/pages/create', [PageController::class, 'create'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/pages/edit', [PageController::class, 'edit'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/pages/store', [PageController::class, 'store'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/pages/update', [PageController::class, 'update'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/settings', [SettingsController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/settings/shipping', [SettingsController::class, 'shipping'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/settings/shipping', [SettingsController::class, 'updateShipping'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/scripts', [ScriptController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/users', [UserController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->post('/admin/users/role', [UserController::class, 'updateRole'], [EnsureInstalled::class, EnsureAdmin::class]);
$router->get('/admin/audit', [AuditLogController::class, 'index'], [EnsureInstalled::class, EnsureAdmin::class]);
