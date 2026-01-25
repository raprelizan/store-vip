<?php

namespace App\Http\Middleware;

use App\Services\VisitorTracker;

class TrackVisitors
{
    public function handle(callable $next): void
    {
        $pdo = $GLOBALS['app_pdo'] ?? null;
        if ($pdo) {
            VisitorTracker::track($pdo);
        }

        $next();
    }
}
