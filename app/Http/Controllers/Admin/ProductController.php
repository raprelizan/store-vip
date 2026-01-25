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

    public function store(): void
    {
        $this->guardCsrf();
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $originalPrice = trim($_POST['original_price'] ?? '') !== '' ? (float)$_POST['original_price'] : null;
        $stock = (int)($_POST['stock_quantity'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $this->pdo->prepare('INSERT INTO products (category_id, name, description, original_price, price, stock_quantity, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([1, $name, $description, $originalPrice, $price, $stock, $isActive]);

        $productId = (int)$this->pdo->lastInsertId();
        $this->storeImages($productId, $_POST['images'] ?? '');

        header('Location: /admin/products');
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        $imagesStmt = $this->pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order');
        $imagesStmt->execute([$id]);
        $images = $imagesStmt->fetchAll();
        View::render('admin.products.edit', compact('product', 'images'));
    }

    public function update(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $originalPrice = trim($_POST['original_price'] ?? '') !== '' ? (float)$_POST['original_price'] : null;
        $stock = (int)($_POST['stock_quantity'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $this->pdo->prepare('UPDATE products SET name = ?, description = ?, original_price = ?, price = ?, stock_quantity = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$name, $description, $originalPrice, $price, $stock, $isActive, $id]);

        $this->pdo->prepare('DELETE FROM product_images WHERE product_id = ?')->execute([$id]);
        $this->storeImages($id, $_POST['images'] ?? '');

        header('Location: /admin/products');
    }

    private function storeImages(int $productId, string $rawImages): void
    {
        $lines = array_filter(array_map('trim', preg_split('/\\r?\\n/', $rawImages)));
        $order = 0;
        foreach ($lines as $path) {
            $stmt = $this->pdo->prepare('INSERT INTO product_images (product_id, path, sort_order, created_at) VALUES (?, ?, ?, NOW())');
            $stmt->execute([$productId, $path, $order++]);
        }
    }

    private function guardCsrf(): void
    {
        if (!\App\Services\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }
    }
}
