<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class OrderController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $orders = $this->pdo->query('SELECT orders.*, products.name as product_name FROM orders JOIN products ON orders.product_id = products.id ORDER BY orders.created_at DESC')->fetchAll();
        View::render('admin.orders.index', compact('orders'));
    }

    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT orders.*, products.name as product_name FROM orders JOIN products ON orders.product_id = products.id WHERE orders.id = ?');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        View::render('admin.orders.show', compact('order'));
    }

    public function updateStatus(): void
    {
        if (!\App\Services\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $status = trim($_POST['status'] ?? 'new');
        $stmt = $this->pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        $this->audit('order.status', 'Updated order #' . $id . ' to ' . $status);
        header('Location: /admin/orders/show?id=' . $id);
    }

    public function print(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT orders.*, products.name as product_name FROM orders JOIN products ON orders.product_id = products.id WHERE orders.id = ?');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        View::render('admin.orders.print', compact('order'));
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
