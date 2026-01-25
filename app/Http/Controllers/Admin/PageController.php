<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class PageController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $pages = $this->pdo->query('SELECT * FROM pages ORDER BY created_at DESC')->fetchAll();
        View::render('admin.pages.index', compact('pages'));
    }

    public function create(): void
    {
        View::render('admin.pages.create');
    }

    public function store(): void
    {
        $this->guardCsrf();
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $stmt = $this->pdo->prepare('INSERT INTO pages (title, slug, content, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$title, $slug, $content]);
        header('Location: /admin/pages');
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM pages WHERE id = ?');
        $stmt->execute([$id]);
        $page = $stmt->fetch();
        View::render('admin.pages.edit', compact('page'));
    }

    public function update(): void
    {
        $this->guardCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $stmt = $this->pdo->prepare('UPDATE pages SET title = ?, slug = ?, content = ? WHERE id = ?');
        $stmt->execute([$title, $slug, $content, $id]);
        header('Location: /admin/pages');
    }

    private function guardCsrf(): void
    {
        if (!\\App\\Services\\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token.';
            exit;
        }
    }
}
