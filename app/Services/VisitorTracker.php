<?php

namespace App\Services;

use PDO;

class VisitorTracker
{
    public static function track(PDO $pdo): void
    {
        $today = date('Y-m-d');
        $fingerprint = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . ($_SERVER['HTTP_USER_AGENT'] ?? ''));

        $stmt = $pdo->prepare('SELECT id FROM visit_dailies WHERE visit_date = ? AND fingerprint = ?');
        $stmt->execute([$today, $fingerprint]);
        if ($stmt->fetch()) {
            return;
        }

        $pdo->prepare('INSERT INTO visit_dailies (visit_date, fingerprint, created_at) VALUES (?, ?, NOW())')
            ->execute([$today, $fingerprint]);
    }
}
