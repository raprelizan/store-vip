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

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $category = $stmt->fetch();
        View::render('admin.categories.edit', compact('category'));
    }
}
