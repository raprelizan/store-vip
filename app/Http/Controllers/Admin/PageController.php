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

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare('SELECT * FROM pages WHERE id = ?');
        $stmt->execute([$id]);
        $page = $stmt->fetch();
        View::render('admin.pages.edit', compact('page'));
    }
}
