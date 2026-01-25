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
}
