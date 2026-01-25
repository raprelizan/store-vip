<?php

namespace App\Http\Middleware;

use App\Services\Security;

class SecurityHeaders
{
    public function handle(callable $next): void
    {
        Security::headers();
        $next();
    }
}
