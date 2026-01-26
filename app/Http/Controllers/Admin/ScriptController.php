<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class ScriptController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $scripts = $this->pdo->query('SELECT * FROM script_snippets ORDER BY created_at DESC')->fetchAll();
        View::render('admin.scripts.index', compact('scripts'));
    }

    public function store(): void
    {
        $this->guardCsrf();
        $name = trim($_POST['name'] ?? '');
        $placement = trim($_POST['placement'] ?? 'head');
        $script = trim($_POST['script'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $this->pdo->prepare('INSERT INTO script_snippets (name, placement, script, is_active, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$name, $placement, $script, $isActive]);
        $this->audit('script.create', 'Created script ' . $name);
        header('Location: /admin/scripts');
    }

    public function update(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $placement = trim($_POST['placement'] ?? 'head');
        $script = trim($_POST['script'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $stmt = $this->pdo->prepare('UPDATE script_snippets SET name = ?, placement = ?, script = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$name, $placement, $script, $isActive, $id]);
        $this->audit('script.update', 'Updated script #' . $id);
        header('Location: /admin/scripts');
    }

    public function delete(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $this->pdo->prepare('DELETE FROM script_snippets WHERE id = ?')->execute([$id]);
        $this->audit('script.delete', 'Deleted script #' . $id);
        header('Location: /admin/scripts');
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
