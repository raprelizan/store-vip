<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class UserController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $users = $this->pdo->query('SELECT id, name, email, role FROM users ORDER BY created_at DESC')->fetchAll();
        View::render('admin.users.index', compact('users'));
    }

    public function updateRole(): void
    {
        if (!\App\Services\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $role = trim($_POST['role'] ?? 'admin');
        $stmt = $this->pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $id]);
        header('Location: /admin/users');
    }
}
