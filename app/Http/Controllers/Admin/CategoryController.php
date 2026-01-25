<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class CategoryController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $categories = $this->pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
        View::render('admin.categories.index', compact('categories'));
    }

    public function create(): void
    {
        View::render('admin.categories.create');
    }

    public function store(): void
    {
        $this->guardCsrf();
        $name = trim($_POST['name'] ?? '');
        $stmt = $this->pdo->prepare('INSERT INTO categories (name, is_active, created_at) VALUES (?, 1, NOW())');
        $stmt->execute([$name]);
        header('Location: /admin/categories');
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $category = $stmt->fetch();
        View::render('admin.categories.edit', compact('category'));
    }

    public function update(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $stmt = $this->pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
        $stmt->execute([$name, $id]);
        header('Location: /admin/categories');
    }

    private function guardCsrf(): void
    {
        if (!\\App\\Services\\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }
    }
}
