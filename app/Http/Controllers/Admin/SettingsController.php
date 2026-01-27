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
        $rows = $this->pdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        View::render('admin.settings.index', compact('settings'));
    }

    public function shipping(): void
    {
        $wilayas = $this->pdo->query('SELECT * FROM wilayas ORDER BY name')->fetchAll();
        View::render('admin.settings.shipping', compact('wilayas'));
    }

    public function updateShipping(): void
    {
        if (!\App\Services\Csrf::check($_POST['csrf_token'] ?? null)) {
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

    public function update(): void
    {
        if (!\App\Services\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }

        $fields = [
            'store_name',
            'store_tagline',
            'contact_phone',
            'contact_email',
            'contact_address',
            'home_hero_title',
            'home_hero_subtitle',
            'home_primary_cta_text',
            'home_primary_cta_link',
            'home_secondary_cta_text',
            'home_secondary_cta_link',
            'home_categories_title',
            'home_featured_title',
            'home_custom_html',
            'home_custom_css',
            'home_custom_js',
            'dashboard_title',
            'dashboard_subtitle',
            'footer_note',
            'order_code_prefix',
            'order_code_padding',
        ];

        $stmt = $this->pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($fields as $field) {
            $value = trim((string)($_POST[$field] ?? ''));
            if (in_array($field, ['home_custom_html', 'home_custom_css', 'home_custom_js'], true)) {
                if ($field === 'home_custom_html') {
                    $value = \App\Services\HtmlSanitizer::sanitize($value);
                }
            }
            $stmt->execute([$field, $value]);
        }

        $this->audit('settings.update', 'Updated store settings');

        header('Location: /admin/settings');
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
