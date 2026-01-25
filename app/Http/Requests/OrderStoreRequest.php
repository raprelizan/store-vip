<?php

namespace App\Http\Requests;

class OrderStoreRequest
{
    public static function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['full_name'] ?? ''))) {
            $errors[] = 'Full name is required.';
        }
        if (!preg_match('/^[0-9+ ]{8,15}$/', $data['phone'] ?? '')) {
            $errors[] = 'Phone number is invalid.';
        }
        if (empty($data['wilaya_id'])) {
            $errors[] = 'Wilaya is required.';
        }

        return $errors;
    }
}
