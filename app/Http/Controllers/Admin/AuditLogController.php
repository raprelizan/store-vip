<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class AuditLogController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $logs = $this->pdo->query('SELECT * FROM audit_logs ORDER BY created_at DESC')->fetchAll();
        View::render('admin.audit.index', compact('logs'));
    }
}
