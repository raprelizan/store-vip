<?php
// Simple cleanup script for logs or temp data.
$logDir = __DIR__ . '/../storage/logs';
$files = glob($logDir . '/*.log');
foreach ($files as $file) {
    if (filemtime($file) < strtotime('-30 days')) {
        unlink($file);
    }
}

echo "Cleanup complete.\n";
