<?php

namespace App\Http\Controllers;

use App\Services\Csrf;
use App\Support\Migrator;
use App\Support\View;
use PDO;
use Throwable;

class InstallController
{
    public function welcome(): void
    {
        View::render('install.welcome');
    }

    public function requirements(): void
    {
        $requirements = [
            'php' => PHP_VERSION,
            'pdo' => extension_loaded('pdo_mysql'),
            'mbstring' => extension_loaded('mbstring'),
            'openssl' => extension_loaded('openssl'),
        ];
        View::render('install.requirements', compact('requirements'));
    }

    public function database(): void
    {
        View::render('install.database');
    }

    public function saveDatabase(): void
    {
        if (!Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            return;
        }

        $_SESSION['install']['db'] = [
            'host' => trim($_POST['db_host'] ?? ''),
            'name' => trim($_POST['db_name'] ?? ''),
            'user' => trim($_POST['db_user'] ?? ''),
            'pass' => trim($_POST['db_pass'] ?? ''),
        ];

        header('Location: /install/admin');
    }

    public function admin(): void
    {
        View::render('install.admin');
    }

    public function finalize(): void
    {
        if (!Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            return;
        }

        $db = $_SESSION['install']['db'] ?? [];
        $adminEmail = trim($_POST['admin_email'] ?? '');
        $adminPassword = $_POST['admin_password'] ?? '';

        if (!$db || $adminEmail === '' || $adminPassword === '') {
            http_response_code(422);
            echo 'Missing data.';
            return;
        }

        try {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['name']);
            $pdo = new PDO($dsn, $db['user'], $db['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            Migrator::run($pdo);

            $passwordHash = password_hash($adminPassword, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())');
            $stmt->execute(['Administrator', $adminEmail, $passwordHash, 'admin']);

            require __DIR__ . '/../../../database/seeders/DatabaseSeeder.php';
            require __DIR__ . '/../../../database/seeders/WilayaSeeder.php';
            require __DIR__ . '/../../../database/seeders/CategorySeeder.php';
            require __DIR__ . '/../../../database/seeders/ProductSeeder.php';
            require __DIR__ . '/../../../database/seeders/PageSeeder.php';
            require __DIR__ . '/../../../database/seeders/SettingsSeeder.php';
            $seeder = new \Database\Seeders\DatabaseSeeder($pdo);
            $seeder->run();

            $envContent = "APP_NAME=\"Store VIP\"\nAPP_URL=\"" . ($_POST['app_url'] ?? '') . "\"\nAPP_ENV=production\nAPP_KEY=" . bin2hex(random_bytes(16)) . "\nAPP_ADMIN_PATH=admin\nAPP_TIMEZONE=Africa/Algiers\n\nDB_HOST={$db['host']}\nDB_PORT=3306\nDB_NAME={$db['name']}\nDB_USER={$db['user']}\nDB_PASS={$db['pass']}\n\nSESSION_SECURE=true\nSESSION_SAMESITE=Lax\n";

            file_put_contents(__DIR__ . '/../../../.env', $envContent);
            file_put_contents(__DIR__ . '/../../../storage/installed.lock', 'installed');

            header('Location: /install/done');
        } catch (Throwable $e) {
            http_response_code(500);
            echo 'Installation failed: ' . $e->getMessage();
        }
    }

    public function done(): void
    {
        View::render('install.done');
    }
}
