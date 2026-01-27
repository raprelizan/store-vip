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

    public function store(): void
    {
        $this->guardCsrf();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = trim($_POST['role'] ?? 'admin');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            http_response_code(422);
            echo 'All fields are required.';
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$name, $email, $hash, $role]);
        $this->audit('user.create', 'Created user ' . $email);
        header('Location: /admin/users');
    }

    public function updateRole(): void
    {
        $this->guardCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $role = trim($_POST['role'] ?? 'admin');
        $stmt = $this->pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $id]);
        $this->audit('user.role', 'Updated role for user #' . $id);
        header('Location: /admin/users');
    }

    public function resetPassword(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $password = $_POST['password'] ?? '';
        if ($password === '') {
            http_response_code(422);
            echo 'Password is required.';
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([$hash, $id]);
        $this->audit('user.password', 'Reset password for user #' . $id);
        header('Location: /admin/users');
    }

    public function delete(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $this->audit('user.delete', 'Deleted user #' . $id);
        header('Location: /admin/users');
    }

    private function guardCsrf(): void
    {
        if (!\App\Services\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }
    }

    private function audit(string $action, string $context = ''): void
    {
        if (!isset($_SESSION['admin_id'])) {
            return;
        }

        $audit = new \App\Services\AuditService($this->pdo);
        $audit->log((int)$_SESSION['admin_id'], $action, $context);
    }
}
