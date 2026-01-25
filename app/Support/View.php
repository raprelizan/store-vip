<?php

namespace App\Support;

class View
{
    public static function render(string $view, array $data = []): void
    {
        $path = __DIR__ . '/../../resources/views/' . str_replace('.', '/', $view) . '.blade.php';
        if (!file_exists($path)) {
            http_response_code(500);
            echo 'View not found.';
            return;
        }

        extract($data, EXTR_SKIP);
        ob_start();
        include $path;
        $content = ob_get_clean();

        echo $content;
    }
}
