<?php

namespace App\Http\Controllers\Admin;

use App\Services\ImageService;

class MediaController
{
    public function upload(): void
    {
        if (!\App\Services\Csrf::check($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo json_encode(['error' => 'Invalid CSRF token.']);
            return;
        }

        if (empty($_FILES['file']) || ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            http_response_code(422);
            echo json_encode(['error' => 'Upload failed.']);
            return;
        }

        $uploadDir = __DIR__ . '/../../../../public/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $name = ImageService::sanitizeFilename($_FILES['file']['name'] ?? 'upload');
        $filename = uniqid('editor_', true) . '_' . $name;
        $destination = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $destination)) {
            http_response_code(500);
            echo json_encode(['error' => 'Could not save file.']);
            return;
        }

        header('Content-Type: application/json');
        $path = '/uploads/' . $filename;
        echo json_encode(['path' => $path, 'link' => $path]);
    }
}
