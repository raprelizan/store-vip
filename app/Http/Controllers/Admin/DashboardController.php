<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class DashboardController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $orders = $this->pdo->query('SELECT status, COUNT(*) as count FROM orders GROUP BY status')->fetchAll();
        $visitors = $this->pdo->query('SELECT visit_date, COUNT(*) as total FROM visit_dailies GROUP BY visit_date ORDER BY visit_date DESC LIMIT 7')->fetchAll();
        View::render('admin.dashboard', compact('orders', 'visitors'));
    }
}
