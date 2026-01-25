<?php

namespace App\Controllers;

use App\Services\Csrf;
use App\Services\VisitorTracker;
use PDO;

class StoreController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function home(): void
    {
        VisitorTracker::track($this->pdo);
        $categories = $this->pdo->query('SELECT * FROM categories WHERE is_active = 1 ORDER BY name')->fetchAll();
        $products = $this->pdo->query('SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 8')->fetchAll();
        include __DIR__ . '/../Views/store/home.php';
    }

    public function products(): void
    {
        VisitorTracker::track($this->pdo);
        $products = $this->pdo->query('SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC')->fetchAll();
        include __DIR__ . '/../Views/store/products.php';
    }

    public function product(int $id): void
    {
        VisitorTracker::track($this->pdo);
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1');
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        $images = $this->pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order');
        $images->execute([$id]);
        $images = $images->fetchAll();

        $wilayas = $this->pdo->query('SELECT * FROM shipping_wilayas WHERE is_enabled = 1 ORDER BY name')->fetchAll();

        include __DIR__ . '/../Views/store/product.php';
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

        $wilayaStmt = $this->pdo->prepare('SELECT * FROM shipping_wilayas WHERE id = ?');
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
        include __DIR__ . '/../Views/store/success.php';
    }
}
