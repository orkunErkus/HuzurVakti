<?php

use App\Controllers\Api\AuthApiController;
use App\Controllers\Api\PrayerApiController;
use App\Controllers\Api\QuranApiController;
use App\Controllers\Api\HadithApiController;
use App\Controllers\Api\DuaApiController;
use App\Controllers\Api\EsmaApiController;
use App\Controllers\Api\TasbihApiController;
use App\Controllers\Api\KhatimApiController;
use App\Controllers\Api\ProfileApiController;
use App\Controllers\Api\FavoriteApiController;
use App\Controllers\Api\NotificationApiController;
use App\Controllers\Api\SearchApiController;
use App\Controllers\Api\QiblaApiController;
use App\Controllers\Api\DiyanetApiController;
use App\Controllers\Api\ReadApiController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\UserController;
use App\Controllers\Admin\ContentController;
use App\Controllers\Admin\SettingController;
use App\Middleware\AuthMiddleware;
use App\Middleware\AdminMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\RateLimitMiddleware;

$router->group('/api/v1', function ($router) {

    // Auth
    $router->post('/register', [AuthApiController::class, 'register']);
    $router->post('/login', [AuthApiController::class, 'login']);
    $router->post('/logout', [AuthApiController::class, 'logout'], [AuthMiddleware::class]);
    $router->post('/refresh-token', [AuthApiController::class, 'refreshToken']);
    $router->post('/forgot-password', [AuthApiController::class, 'forgotPassword']);
    $router->post('/reset-password', [AuthApiController::class, 'resetPassword']);

    // Profile
    $router->get('/profile', [ProfileApiController::class, 'index'], [AuthMiddleware::class]);
    $router->put('/profile', [ProfileApiController::class, 'update'], [AuthMiddleware::class]);
    $router->put('/settings', [ProfileApiController::class, 'updateSettings'], [AuthMiddleware::class]);
    $router->put('/theme', [ProfileApiController::class, 'updateTheme'], [AuthMiddleware::class]);
    $router->post('/profile/location', [ProfileApiController::class, 'saveLocation'], [AuthMiddleware::class]);

    // Prayer
    $router->get('/prayer/today', [PrayerApiController::class, 'today']);
    $router->get('/prayer/week', [PrayerApiController::class, 'week']);
    $router->get('/prayer/month', [PrayerApiController::class, 'month']);
    $router->get('/prayer/location', [PrayerApiController::class, 'byLocation']);
    $router->get('/prayer/next', [PrayerApiController::class, 'next']);

    // Quran
    $router->get('/quran/surahs', [QuranApiController::class, 'surahs']);
    $router->get('/quran/surah/{id}', [QuranApiController::class, 'surah']);
    $router->get('/quran/juz/{id}', [QuranApiController::class, 'juz']);
    $router->get('/quran/page/{id}', [QuranApiController::class, 'page']);
    $router->get('/quran/search', [QuranApiController::class, 'search']);
    $router->post('/quran/bookmark', [QuranApiController::class, 'addBookmark'], [AuthMiddleware::class]);
    $router->delete('/quran/bookmark', [QuranApiController::class, 'removeBookmark'], [AuthMiddleware::class]);

    // Quran Read Status
    $router->post('/quran/read', [ReadApiController::class, 'toggle'], [AuthMiddleware::class]);
    $router->post('/quran/read-all', [ReadApiController::class, 'toggleAll'], [AuthMiddleware::class]);
    $router->get('/quran/read-status', [ReadApiController::class, 'status'], [AuthMiddleware::class]);
    $router->get('/quran/read-all-status', [ReadApiController::class, 'allStatus'], [AuthMiddleware::class]);

    // Hadith
    $router->get('/hadiths', [HadithApiController::class, 'index']);
    $router->get('/hadith/random', [HadithApiController::class, 'random']);
    $router->get('/hadith/category/{category}', [HadithApiController::class, 'byCategory']);
    $router->get('/hadith/{id}', [HadithApiController::class, 'detail']);

    // Dua
    $router->get('/duas', [DuaApiController::class, 'index']);
    $router->get('/dua/random', [DuaApiController::class, 'random']);
    $router->get('/dua/category/{category}', [DuaApiController::class, 'byCategory']);
    $router->get('/dua/{id}', [DuaApiController::class, 'detail']);

    // Esma
    $router->get('/esma', [EsmaApiController::class, 'index']);
    $router->get('/esma/{id}', [EsmaApiController::class, 'detail']);

    // Tasbih
    $router->post('/tasbih/start', [TasbihApiController::class, 'start'], [AuthMiddleware::class]);
    $router->post('/tasbih/save', [TasbihApiController::class, 'save'], [AuthMiddleware::class]);
    $router->get('/tasbih/history', [TasbihApiController::class, 'history'], [AuthMiddleware::class]);
    $router->delete('/tasbih/history', [TasbihApiController::class, 'deleteHistory'], [AuthMiddleware::class]);

    // Khatim
    $router->post('/khatim/create', [KhatimApiController::class, 'create'], [AuthMiddleware::class]);
    $router->get('/khatim', [KhatimApiController::class, 'index'], [AuthMiddleware::class]);
    $router->put('/khatim/progress', [KhatimApiController::class, 'updateProgress'], [AuthMiddleware::class]);
    $router->delete('/khatim/{id}', [KhatimApiController::class, 'delete'], [AuthMiddleware::class]);

    // Favorites
    $router->post('/favorite', [FavoriteApiController::class, 'add'], [AuthMiddleware::class]);
    $router->get('/favorite', [FavoriteApiController::class, 'index'], [AuthMiddleware::class]);
    $router->delete('/favorite', [FavoriteApiController::class, 'remove'], [AuthMiddleware::class]);

    // Notifications
    $router->get('/notifications', [NotificationApiController::class, 'index'], [AuthMiddleware::class]);
    $router->put('/notifications/read', [NotificationApiController::class, 'markRead'], [AuthMiddleware::class]);
    $router->delete('/notifications/{id}', [NotificationApiController::class, 'delete'], [AuthMiddleware::class]);

    // Search
    $router->get('/search', [SearchApiController::class, 'search']);

    // Qibla
    $router->get('/qibla', [QiblaApiController::class, 'calculate']);

    // Diyanet Prayer Times
    $router->get('/diyanet/search', [DiyanetApiController::class, 'search']);
    $router->get('/diyanet/prayertimes', [DiyanetApiController::class, 'prayerTimes']);

    // Admin
    $router->group('/admin', function ($router) {
        $router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->get('/users', [UserController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->get('/users/{id}', [UserController::class, 'detail'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->put('/users/{id}', [UserController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->delete('/users/{id}', [UserController::class, 'delete'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->get('/logs', [SettingController::class, 'logs'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->get('/statistics', [DashboardController::class, 'statistics'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->post('/send-notification', [DashboardController::class, 'sendNotification'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->post('/dua', [ContentController::class, 'storeDua'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->put('/dua/{id}', [ContentController::class, 'updateDua'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->delete('/dua/{id}', [ContentController::class, 'deleteDua'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->post('/hadith', [ContentController::class, 'storeHadith'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->put('/hadith/{id}', [ContentController::class, 'updateHadith'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->delete('/hadith/{id}', [ContentController::class, 'deleteHadith'], [AuthMiddleware::class, AdminMiddleware::class]);
        $router->post('/event', [ContentController::class, 'storeEvent'], [AuthMiddleware::class, AdminMiddleware::class]);
    }, [], [RateLimitMiddleware::class]);

}, [], [CsrfMiddleware::class]);
