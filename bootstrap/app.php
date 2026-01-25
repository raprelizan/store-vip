<?php

require_once __DIR__ . '/../app/Services/Env.php';
require_once __DIR__ . '/../app/Services/Database.php';
require_once __DIR__ . '/../app/Services/Security.php';
require_once __DIR__ . '/../app/Services/Csrf.php';
require_once __DIR__ . '/../app/Services/RateLimiter.php';
require_once __DIR__ . '/../app/Services/VisitorTracker.php';
require_once __DIR__ . '/../app/Support/Router.php';
require_once __DIR__ . '/../app/Support/View.php';
require_once __DIR__ . '/../app/Support/Config.php';

use App\Services\Env;
use App\Services\Database;
use App\Services\Security;
use App\Support\Config;
use App\Support\Router;

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('App\\', '', $class);
    $path = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($path)) {
        require_once $path;
    }
});

Env::load(__DIR__ . '/../.env');

$config = Config::load();
Security::headers();
Security::startSession();
$pdo = Database::connect($config['database']);

$router = new Router($config, $pdo);

require __DIR__ . '/../routes/web.php';
require __DIR__ . '/../routes/admin.php';
require __DIR__ . '/../routes/install.php';
require __DIR__ . '/../routes/api.php';

return $router;
