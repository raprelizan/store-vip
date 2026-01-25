<?php

namespace App\Http\Requests;

class ProductUpdateRequest
{
    public static function validate(array $data): array
    {
        return ProductStoreRequest::validate($data);
    }
}
