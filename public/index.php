<?php

define('ROOT_PATH', '/home/u656038300/domains/huzurvakti.softdata.com.tr/huzur_vakti');

$config = require ROOT_PATH . '/config.php';
foreach ($config as $k => $v) {
    $_ENV[$k] = $v;
    putenv("$k=$v");
}

require ROOT_PATH . '/vendor/autoload.php';

session_start();

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

$router = new App\Core\Router();

require ROOT_PATH . '/routes/web.php';
require ROOT_PATH . '/routes/api.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $uri);
