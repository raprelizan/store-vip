<?php

namespace App\Services;

class ImageService
{
    public static function sanitizeFilename(string $name): string
    {
        return preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
    }
}
