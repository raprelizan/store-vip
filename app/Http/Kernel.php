<?php

namespace App\Http;

class Kernel
{
    public array $middleware = [
        \App\Http\Middleware\SecurityHeaders::class,
    ];
}
