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
        $products = $this->pdo->query('SELECT products.*, categories.name as category_name FROM products LEFT JOIN categories ON products.category_id = categories.id ORDER BY products.created_at DESC')->fetchAll();
        View::render('admin.products.index', compact('products'));
    }

    public function create(): void
    {
        $categories = $this->pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
        View::render('admin.products.create', compact('categories'));
    }

    public function store(): void
    {
        $this->guardCsrf();
        $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $originalPrice = trim($_POST['original_price'] ?? '') !== '' ? (float)$_POST['original_price'] : null;
        $stock = (int)($_POST['stock_quantity'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($this->hasOriginalPriceColumn()) {
            $stmt = $this->pdo->prepare('INSERT INTO products (category_id, name, description, original_price, price, stock_quantity, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
            $stmt->execute([$categoryId, $name, $description, $originalPrice, $price, $stock, $isActive]);
        } else {
            $stmt = $this->pdo->prepare('INSERT INTO products (category_id, name, description, price, stock_quantity, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
            $stmt->execute([$categoryId, $name, $description, $price, $stock, $isActive]);
        }

        $productId = (int)$this->pdo->lastInsertId();
        $this->storeImages($productId, $_POST['images'] ?? '');
        $this->audit('product.create', 'Created product #' . $productId);

        header('Location: /admin/products');
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        $categories = $this->pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
        $imagesStmt = $this->pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order');
        $imagesStmt->execute([$id]);
        $images = $imagesStmt->fetchAll();
        View::render('admin.products.edit', compact('product', 'images', 'categories'));
    }

    public function update(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $originalPrice = trim($_POST['original_price'] ?? '') !== '' ? (float)$_POST['original_price'] : null;
        $stock = (int)($_POST['stock_quantity'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($this->hasOriginalPriceColumn()) {
            $stmt = $this->pdo->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, original_price = ?, price = ?, stock_quantity = ?, is_active = ? WHERE id = ?');
            $stmt->execute([$categoryId, $name, $description, $originalPrice, $price, $stock, $isActive, $id]);
        } else {
            $stmt = $this->pdo->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, stock_quantity = ?, is_active = ? WHERE id = ?');
            $stmt->execute([$categoryId, $name, $description, $price, $stock, $isActive, $id]);
        }

        $this->pdo->prepare('DELETE FROM product_images WHERE product_id = ?')->execute([$id]);
        $this->storeImages($id, $_POST['images'] ?? '');
        $this->audit('product.update', 'Updated product #' . $id);

        header('Location: /admin/products');
    }

    public function delete(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $this->pdo->prepare('DELETE FROM product_images WHERE product_id = ?')->execute([$id]);
        $this->pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
        $this->audit('product.delete', 'Deleted product #' . $id);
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

    private function audit(string $action, string $context = ''): void
    {
        if (!isset($_SESSION['admin_id'])) {
            return;
        }

        $audit = new \App\Services\AuditService($this->pdo);
        $audit->log((int)$_SESSION['admin_id'], $action, $context);
    }

    private function hasOriginalPriceColumn(): bool
    {
        static $hasColumn = null;
        if ($hasColumn !== null) {
            return $hasColumn;
        }

        $stmt = $this->pdo->query("SHOW COLUMNS FROM products LIKE 'original_price'");
        $hasColumn = $stmt && $stmt->fetch() ? true : false;
        return $hasColumn;
    }
}
