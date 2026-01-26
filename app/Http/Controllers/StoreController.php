<?php

namespace App\Http\Controllers;

use App\Services\Csrf;
use App\Support\View;
use PDO;

class StoreController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function home(): void
    {
        $categories = $this->pdo->query('SELECT * FROM categories WHERE is_active = 1 ORDER BY name')->fetchAll();
        $products = $this->pdo->query('SELECT products.*, (SELECT path FROM product_images WHERE product_id = products.id ORDER BY sort_order LIMIT 1) as image_path FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 8')->fetchAll();

        View::render('store.home', compact('categories', 'products'));
    }

    public function products(): void
    {
        $products = $this->pdo->query('SELECT products.*, (SELECT path FROM product_images WHERE product_id = products.id ORDER BY sort_order LIMIT 1) as image_path FROM products WHERE is_active = 1 ORDER BY created_at DESC')->fetchAll();
        View::render('store.products', compact('products'));
    }

    public function product(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1');
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        $images = $this->pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order');
        $images->execute([$id]);
        $images = $images->fetchAll();

        $wilayas = $this->pdo->query('SELECT * FROM wilayas WHERE is_enabled = 1 ORDER BY name')->fetchAll();

        View::render('store.product', compact('product', 'images', 'wilayas'));
    }

    public function order(): void
    {
        if (!Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $wilayaId = (int)($_POST['wilaya_id'] ?? 0);

        if ($productId <= 0 || $fullName === '' || $phone === '') {
            http_response_code(422);
            echo 'Validation error.';
            return;
        }

        $productStmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $productStmt->execute([$productId]);
        $product = $productStmt->fetch();

        $wilayaStmt = $this->pdo->prepare('SELECT * FROM wilayas WHERE id = ?');
        $wilayaStmt->execute([$wilayaId]);
        $wilaya = $wilayaStmt->fetch();

        if (!$product || !$wilaya) {
            http_response_code(404);
            echo 'Not found.';
            return;
        }

        $deliveryPrice = (float)$wilaya['delivery_price'];
        $total = (float)$product['price'] + $deliveryPrice;

        $stmt = $this->pdo->prepare('INSERT INTO orders (product_id, full_name, phone, wilaya_id, delivery_price, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$productId, $fullName, $phone, $wilayaId, $deliveryPrice, $total, 'new']);

        header('Location: /success?order=' . $this->pdo->lastInsertId());
    }

    public function success(): void
    {
        $orderId = (int)($_GET['order'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT orders.*, products.name as product_name FROM orders JOIN products ON orders.product_id = products.id WHERE orders.id = ?');
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        View::render('store.order_success', compact('order'));
    }

    public function page(): void
    {
        $slug = trim($_GET['slug'] ?? '');
        $stmt = $this->pdo->prepare('SELECT * FROM pages WHERE slug = ?');
        $stmt->execute([$slug]);
        $page = $stmt->fetch();

        View::render('store.page', compact('page'));
    }
}
