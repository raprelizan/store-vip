<?php

namespace App\Controllers;

use App\Services\Csrf;
use App\Services\RateLimiter;
use PDO;

class AdminController
{
    public function __construct(private PDO $pdo, private array $config)
    {
    }

    public function loginForm(): void
    {
        include __DIR__ . '/../Views/admin/login.php';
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

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            echo 'Invalid credentials.';
            return;
        }

        $_SESSION['admin_id'] = $user['id'];
        header('Location: /' . $this->config['admin_path']);
    }

    public function logout(): void
    {
        unset($_SESSION['admin_id']);
        header('Location: /' . $this->config['admin_path'] . '/login');
    }

    public function dashboard(): void
    {
        $this->guard();
        $orders = $this->pdo->query('SELECT status, COUNT(*) as count FROM orders GROUP BY status')->fetchAll();
        $visitors = $this->pdo->query('SELECT visit_date, COUNT(*) as total FROM visitors_daily GROUP BY visit_date ORDER BY visit_date DESC LIMIT 7')->fetchAll();
        include __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function orders(): void
    {
        $this->guard();
        $orders = $this->pdo->query('SELECT orders.*, products.name as product_name FROM orders JOIN products ON orders.product_id = products.id ORDER BY orders.created_at DESC')->fetchAll();
        include __DIR__ . '/../Views/admin/orders.php';
    }

    public function products(): void
    {
        $this->guard();
        $products = $this->pdo->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();
        include __DIR__ . '/../Views/admin/products.php';
    }

    private function guard(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /' . $this->config['admin_path'] . '/login');
            exit;
        }
    }
}
