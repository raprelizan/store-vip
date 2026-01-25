<?php

namespace App\Http\Requests;

class ProductStoreRequest
{
    public static function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['name'] ?? ''))) {
            $errors[] = 'Name is required.';
        }
        if (!is_numeric($data['price'] ?? null)) {
            $errors[] = 'Price is required.';
        }

        return $errors;
    }
}
