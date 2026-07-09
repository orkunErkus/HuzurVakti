<?php

return [
    'name' => env('APP_NAME', 'Huzur Vakti'),
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost:8000'),
    'key' => env('APP_KEY'),
    'timezone' => 'Europe/Istanbul',
    'locale' => 'tr',
    'fallback_locale' => 'tr',
    'maintenance' => [
        'driver' => 'file',
    ],
];
