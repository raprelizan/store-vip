<?php

namespace App\Http\Middleware;

class EnsureInstalled
{
    public function handle(callable $next): void
    {
        if (!file_exists(__DIR__ . '/../../../storage/installed.lock')) {
            header('Location: /install');
            exit;
        }

        $next();
    }
}
