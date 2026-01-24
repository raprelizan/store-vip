<?php

return [
    'name' => getenv('APP_NAME') ?: 'Store VIP',
    'url' => getenv('APP_URL') ?: 'http://localhost',
    'env' => getenv('APP_ENV') ?: 'production',
    'key' => getenv('APP_KEY') ?: '',
    'admin_path' => getenv('APP_ADMIN_PATH') ?: 'admin',
    'timezone' => getenv('APP_TIMEZONE') ?: 'Africa/Algiers',
];
