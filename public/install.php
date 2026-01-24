<?php
require_once __DIR__ . '/../app/Services/Env.php';
require_once __DIR__ . '/../app/Services/RateLimiter.php';
require_once __DIR__ . '/../app/Services/Csrf.php';

use App\Services\Env;
use App\Services\RateLimiter;
use App\Services\Csrf;

$lockFile = __DIR__ . '/../storage/installed.lock';
if (file_exists($lockFile)) {
    http_response_code(404);
    echo 'Installer disabled.';
    exit;
}

session_start();

if (!RateLimiter::hit('installer', 10, 300)) {
    http_response_code(429);
    echo 'Too many attempts. Try again later.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::check($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        echo 'Invalid CSRF token.';
        exit;
    }

    $dbHost = trim($_POST['db_host'] ?? '');
    $dbName = trim($_POST['db_name'] ?? '');
    $dbUser = trim($_POST['db_user'] ?? '');
    $dbPass = trim($_POST['db_pass'] ?? '');
    $adminEmail = trim($_POST['admin_email'] ?? '');
    $adminPassword = $_POST['admin_password'] ?? '';

    if ($dbHost === '' || $dbName === '' || $dbUser === '' || $adminEmail === '' || $adminPassword === '') {
        $error = 'All fields are required.';
    } else {
        try {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $dbHost, $dbName);
            $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $migrationFiles = glob(__DIR__ . '/../database/migrations/*.sql');
            foreach ($migrationFiles as $file) {
                $sql = file_get_contents($file);
                $pdo->exec($sql);
            }

            $passwordHash = password_hash($adminPassword, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())');
            $stmt->execute(['Administrator', $adminEmail, $passwordHash, 'admin']);

            require __DIR__ . '/../database/seeders/seed.php';

            $envContent = "APP_NAME=\"Store VIP\"\nAPP_URL=\"" . ($_POST['app_url'] ?? '') . "\"\nAPP_ENV=production\nAPP_KEY=" . bin2hex(random_bytes(16)) . "\nAPP_ADMIN_PATH=admin\nAPP_TIMEZONE=Africa/Algiers\n\nDB_HOST={$dbHost}\nDB_PORT=3306\nDB_NAME={$dbName}\nDB_USER={$dbUser}\nDB_PASS={$dbPass}\n\nSESSION_SECURE=true\nSESSION_SAMESITE=Lax\n";

            file_put_contents(__DIR__ . '/../.env', $envContent);
            file_put_contents($lockFile, 'installed');

            header('Location: /');
            exit;
        } catch (Throwable $e) {
            $error = 'Installation failed: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Installer</title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
  <div class="container">
    <h1>Store VIP Installer</h1>
    <?php if (!empty($error)): ?>
      <div class="card"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
      <label>App URL
        <input type="text" name="app_url" placeholder="https://your-domain.com">
      </label>
      <label>DB Host
        <input type="text" name="db_host" required>
      </label>
      <label>DB Name
        <input type="text" name="db_name" required>
      </label>
      <label>DB User
        <input type="text" name="db_user" required>
      </label>
      <label>DB Password
        <input type="password" name="db_pass">
      </label>
      <label>Admin Email
        <input type="email" name="admin_email" required>
      </label>
      <label>Admin Password
        <input type="password" name="admin_password" required>
      </label>
      <button class="button" type="submit">Install</button>
    </form>
  </div>
</body>
</html>
