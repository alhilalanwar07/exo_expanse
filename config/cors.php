<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'mcp', '.well-known/mcp/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'], // Izinkan akses dari mobile app
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];