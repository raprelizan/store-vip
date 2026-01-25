<?php

namespace App\Http\Requests;

class SettingsUpdateRequest
{
    public static function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['store_name'] ?? ''))) {
            $errors[] = 'Store name is required.';
        }
        return $errors;
    }
}
