<?php

namespace App\Http\Requests;

class AdminLoginRequest
{
    public static function validate(array $data): array
    {
        $errors = [];
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email is invalid.';
        }
        if (empty($data['password'])) {
            $errors[] = 'Password is required.';
        }

        return $errors;
    }
}
