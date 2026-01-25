<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class SettingsController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $settings = $this->pdo->query('SELECT * FROM settings')->fetchAll();
        View::render('admin.settings.index', compact('settings'));
    }

    public function shipping(): void
    {
        $wilayas = $this->pdo->query('SELECT * FROM wilayas ORDER BY name')->fetchAll();
        View::render('admin.settings.shipping', compact('wilayas'));
    }

    public function updateShipping(): void
    {
        if (!\\App\\Services\\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }

        $ids = $_POST['id'] ?? [];
        foreach ($ids as $index => $id) {
            $delivery = (float)($_POST['delivery_price'][$index] ?? 0);
            $office = (float)($_POST['office_price'][$index] ?? 0);
            $enabled = isset($_POST['is_enabled'][$index]) ? 1 : 0;
            $stmt = $this->pdo->prepare('UPDATE wilayas SET delivery_price = ?, office_price = ?, is_enabled = ? WHERE id = ?');
            $stmt->execute([$delivery, $office, $enabled, $id]);
        }

        header('Location: /admin/settings/shipping');
    }
}
