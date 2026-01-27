<?php

namespace App\Http\Controllers;

use App\Services\Csrf;
use App\Support\OrderCode;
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
        $blocks = $this->getBlocks('home');

        View::render('store.home', compact('categories', 'products', 'blocks'));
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
        $blocks = $this->getBlocks('product');

        View::render('store.product', compact('product', 'images', 'wilayas', 'blocks'));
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
        $stmt = $this->pdo->prepare('SELECT orders.*, products.name as product_name, wilayas.name as wilaya_name FROM orders JOIN products ON orders.product_id = products.id JOIN wilayas ON orders.wilaya_id = wilayas.id WHERE orders.id = ?');
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        if ($order) {
            $settings = $GLOBALS['app_config']['settings'] ?? [];
            $order['order_code'] = OrderCode::format((int)$order['id'], $settings);
        }

        View::render('store.order_success', compact('order'));
    }

    public function page(): void
    {
        $slug = trim($_GET['slug'] ?? '');
        $stmt = $this->pdo->prepare('SELECT * FROM pages WHERE slug = ?');
        $stmt->execute([$slug]);
        $page = $stmt->fetch();

        $blocks = $this->getBlocks('page', $slug);
        View::render('store.page', compact('page', 'blocks'));
    }

    private function getBlocks(string $type, ?string $slug = null): array
    {
        $sql = 'SELECT * FROM content_blocks WHERE is_active = 1 AND target_type = ?';
        $params = [$type];
        if ($type === 'page') {
            $sql .= ' AND target_slug = ?';
            $params[] = $slug;
        }
        $sql .= ' ORDER BY sort_order ASC, created_at DESC';
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            return [];
        }
    }
}
