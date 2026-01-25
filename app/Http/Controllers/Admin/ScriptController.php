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
}
