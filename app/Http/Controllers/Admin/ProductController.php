<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class ProductController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $products = $this->pdo->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();
        View::render('admin.products.index', compact('products'));
    }

    public function create(): void
    {
        View::render('admin.products.create');
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        View::render('admin.products.edit', compact('product'));
    }
}
