<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class BlockController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $blocks = $this->pdo->query('SELECT * FROM content_blocks ORDER BY sort_order ASC, created_at DESC')->fetchAll();
        View::render('admin.blocks.index', compact('blocks'));
    }

    public function store(): void
    {
        $this->guardCsrf();
        $title = trim($_POST['title'] ?? '');
        $targetType = trim($_POST['target_type'] ?? 'home');
        $targetSlug = trim($_POST['target_slug'] ?? '') ?: null;
        $position = trim($_POST['position'] ?? 'bottom');
        $content = \App\Services\HtmlSanitizer::sanitize(trim($_POST['content'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $this->pdo->prepare('INSERT INTO content_blocks (title, target_type, target_slug, position, content, sort_order, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$title, $targetType, $targetSlug, $position, $content, $sortOrder, $isActive]);
        $this->audit('block.create', 'Created block ' . $title);
        header('Location: /admin/blocks');
    }

    public function update(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $targetType = trim($_POST['target_type'] ?? 'home');
        $targetSlug = trim($_POST['target_slug'] ?? '') ?: null;
        $position = trim($_POST['position'] ?? 'bottom');
        $content = \App\Services\HtmlSanitizer::sanitize(trim($_POST['content'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $this->pdo->prepare('UPDATE content_blocks SET title = ?, target_type = ?, target_slug = ?, position = ?, content = ?, sort_order = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$title, $targetType, $targetSlug, $position, $content, $sortOrder, $isActive, $id]);
        $this->audit('block.update', 'Updated block #' . $id);
        header('Location: /admin/blocks');
    }

    public function delete(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $this->pdo->prepare('DELETE FROM content_blocks WHERE id = ?')->execute([$id]);
        $this->audit('block.delete', 'Deleted block #' . $id);
        header('Location: /admin/blocks');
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
}
