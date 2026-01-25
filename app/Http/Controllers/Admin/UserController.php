<?php

namespace App\Http\Controllers\Admin;

use App\Support\View;
use PDO;

class UserController
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = $GLOBALS['app_pdo'];
    }

    public function index(): void
    {
        $users = $this->pdo->query('SELECT id, name, email, role FROM users ORDER BY created_at DESC')->fetchAll();
        View::render('admin.users.index', compact('users'));
    }
}
