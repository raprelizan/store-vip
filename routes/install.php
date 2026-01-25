<?php

use App\Http\Controllers\InstallController;
use App\Http\Middleware\BlockInstallerIfInstalled;

$router->get('/install', [InstallController::class, 'welcome'], [BlockInstallerIfInstalled::class]);
$router->get('/install/requirements', [InstallController::class, 'requirements'], [BlockInstallerIfInstalled::class]);
$router->get('/install/database', [InstallController::class, 'database'], [BlockInstallerIfInstalled::class]);
$router->post('/install/database', [InstallController::class, 'saveDatabase'], [BlockInstallerIfInstalled::class]);
$router->get('/install/admin', [InstallController::class, 'admin'], [BlockInstallerIfInstalled::class]);
$router->post('/install/finalize', [InstallController::class, 'finalize'], [BlockInstallerIfInstalled::class]);
$router->get('/install/done', [InstallController::class, 'done'], [BlockInstallerIfInstalled::class]);
