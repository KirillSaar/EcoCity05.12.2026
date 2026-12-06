<?php
return [
'name' => env('APP_NAME', 'EcoCity'), 'env' => env('APP_ENV', 'production'), 'debug' => (bool) env('APP_DEBUG', false), 'url' => env('APP_URL', 'http://localhost'), 'timezone' => 'UTC', 'locale' => 'ru', 'fallback_locale' => 'ru', 'faker_locale' => 'ru_RU', 'key' => env('APP_KEY'), 'cipher' => 'AES-256-CBC', 'maintenance' => ['driver' => 'file', 'store' => 'database'],
];
