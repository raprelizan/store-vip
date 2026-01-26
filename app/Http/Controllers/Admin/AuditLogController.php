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
        $logs = $this->pdo->query('SELECT audit_logs.*, users.email as user_email FROM audit_logs LEFT JOIN users ON audit_logs.user_id = users.id ORDER BY audit_logs.created_at DESC')->fetchAll();
        View::render('admin.audit.index', compact('logs'));
    }
}
