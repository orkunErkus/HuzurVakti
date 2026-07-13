<?php

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/vendor/autoload.php';

// .env dosyası varsa yükle (local development)
if (file_exists(ROOT_PATH . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
    $dotenv->load();
} else {
    // Hostinger veya başka hosting ortam değişkenleri
    // PHP native getenv() ile okunur (zaten env() helper'ında destekleniyor)
    // Hiçbir şey yapmamıza gerek yok, env() helper'ı getenv() ile okuyor
}

// Ortam değişkenlerini $_ENV'e de aktar (Hostinger uyumluluğu)
$envKeys = [
    'APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'APP_KEY',
    'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD',
    'JWT_SECRET', 'JWT_EXPIRY', 'JWT_REFRESH_EXPIRY',
    'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_ENCRYPTION',
    'FCM_SERVER_KEY', 'RATE_LIMIT_MAX', 'RATE_LIMIT_WINDOW'
];

foreach ($envKeys as $key) {
    if (!isset($_ENV[$key]) || $_ENV[$key] === null || $_ENV[$key] === '') {
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

session_start();

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

if (env('APP_ENV') === 'production') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

$router = new App\Core\Router();

require ROOT_PATH . '/routes/web.php';
require ROOT_PATH . '/routes/api.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $uri);
