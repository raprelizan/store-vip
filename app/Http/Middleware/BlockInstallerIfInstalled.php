<?php

namespace App\Http\Middleware;

class BlockInstallerIfInstalled
{
    public function handle(callable $next): void
    {
        if (file_exists(__DIR__ . '/../../../storage/installed.lock')) {
            http_response_code(404);
            echo 'Installer disabled.';
            return;
        }

        $next();
    }
}
