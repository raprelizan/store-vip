<?php

require_once __DIR__ . '/Services/Env.php';
require_once __DIR__ . '/Services/Database.php';
require_once __DIR__ . '/Services/Security.php';
require_once __DIR__ . '/Services/Csrf.php';
require_once __DIR__ . '/Services/RateLimiter.php';
require_once __DIR__ . '/Services/VisitorTracker.php';

use App\Services\Env;
use App\Services\Database;
use App\Services\Security;

Env::load(__DIR__ . '/../.env');

$config = require __DIR__ . '/../config/app.php';
$dbConfig = require __DIR__ . '/../config/database.php';

date_default_timezone_set($config['timezone']);
Security::headers();
Security::startSession();

$pdo = Database::connect($dbConfig);

return [$config, $pdo];
