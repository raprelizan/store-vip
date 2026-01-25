<?php

return [
    'session_secure' => getenv('SESSION_SECURE') ?: true,
    'session_samesite' => getenv('SESSION_SAMESITE') ?: 'Lax',
];
