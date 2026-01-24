<?php

namespace App\Services;

class Security
{
    public static function headers(): void
    {
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
        header('Content-Security-Policy: default-src \'self\'; img-src \'self\' data:; style-src \'self\' \'unsafe-inline\'; script-src \'self\'; frame-ancestors \'none\';');
    }

    public static function startSession(): void
    {
        $secure = filter_var(getenv('SESSION_SECURE') ?: 'true', FILTER_VALIDATE_BOOLEAN);
        $sameSite = getenv('SESSION_SAMESITE') ?: 'Lax';

        session_set_cookie_params([
            'secure' => $secure,
            'httponly' => true,
            'samesite' => $sameSite,
        ]);
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }
}
