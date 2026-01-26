<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Services\Csrf;
use App\Services\RateLimiter;
use App\Support\View;
use PDO;

class AuthController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function showLogin(): void
    {
        View::render('admin.login');
    }

    public function login(): void
    {
        if (!RateLimiter::hit('admin_login', 5, 60)) {
            http_response_code(429);
            echo 'Too many attempts. Try again later.';
            return;
        }

        if (!Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            return;
        }

        $errors = AdminLoginRequest::validate($_POST);
        if ($errors) {
            http_response_code(422);
            echo implode(' ', $errors);
            return;
        }

        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([trim($_POST['email'])]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($_POST['password'], $user['password_hash'])) {
            http_response_code(401);
            echo 'Invalid credentials.';
            return;
        }

        $_SESSION['admin_id'] = $user['id'];
        $audit = new \App\Services\AuditService($this->pdo);
        $audit->log((int)$user['id'], 'auth.login', 'Admin login');
        header('Location: /admin');
    }

    public function logout(): void
    {
        if (isset($_SESSION['admin_id'])) {
            $audit = new \App\Services\AuditService($this->pdo);
            $audit->log((int)$_SESSION['admin_id'], 'auth.logout', 'Admin logout');
        }
        unset($_SESSION['admin_id']);
        header('Location: /admin/login');
    }
}
