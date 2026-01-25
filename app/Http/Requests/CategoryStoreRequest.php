<?php

namespace App\Http\Requests;

class CategoryStoreRequest
{
    public static function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['name'] ?? ''))) {
            $errors[] = 'Name is required.';
        }
        return $errors;
    }
}
