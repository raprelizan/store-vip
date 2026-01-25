<?php

namespace App\Http\Middleware;

class EnsureAdmin
{
    public function handle(callable $next): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        $next();
    }
}
