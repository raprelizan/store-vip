<?php

namespace App\Services;

class RateLimiter
{
    public static function hit(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $now = time();
        if (!isset($_SESSION['rate_limits'][$key])) {
            $_SESSION['rate_limits'][$key] = ['attempts' => 0, 'expires' => $now + $decaySeconds];
        }

        $entry = &$_SESSION['rate_limits'][$key];
        if ($entry['expires'] < $now) {
            $entry = ['attempts' => 0, 'expires' => $now + $decaySeconds];
        }

        $entry['attempts']++;
        return $entry['attempts'] <= $maxAttempts;
    }
}
