<?php

namespace App\Http\Requests;

class PageStoreRequest
{
    public static function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['title'] ?? ''))) {
            $errors[] = 'Title is required.';
        }
        if (empty(trim($data['content'] ?? ''))) {
            $errors[] = 'Content is required.';
        }
        return $errors;
    }
}
