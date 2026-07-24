<?php

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\PrayerController;
use App\Controllers\QuranController;
use App\Controllers\HadithController;
use App\Controllers\DuaController;
use App\Controllers\EsmaController;
use App\Controllers\TasbihController;
use App\Controllers\KhatimController;
use App\Controllers\ProfileController;
use App\Controllers\SearchController;
use App\Controllers\QiblaController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/anasayfa', [HomeController::class, 'index']);

// Auth
$router->get('/giris', [AuthController::class, 'loginForm']);
$router->post('/giris', [AuthController::class, 'login']);
$router->get('/kayit', [AuthController::class, 'registerForm']);
$router->post('/kayit', [AuthController::class, 'register']);
$router->get('/cikis', [AuthController::class, 'logout']);
$router->get('/sifre-sifirlama', [AuthController::class, 'forgotPasswordForm']);
$router->post('/sifre-sifirlama', [AuthController::class, 'forgotPassword']);

// Prayer Times
$router->get('/namaz', [PrayerController::class, 'index']);

// Quran
$router->get('/kuran', [QuranController::class, 'index']);
$router->get('/kuran/sure/{id}', [QuranController::class, 'surah']);
$router->get('/kuran/cuz/{id}', [QuranController::class, 'juz']);
$router->get('/kuran/sayfa/{id}', [QuranController::class, 'page']);

// Hadith
$router->get('/hadis', [HadithController::class, 'index']);
$router->get('/hadis/kategori/{category}', [HadithController::class, 'category']);
$router->get('/hadis/{id}', [HadithController::class, 'detail']);

// Duas
$router->get('/dualar', [DuaController::class, 'index']);
$router->get('/dualar/kategori/{category}', [DuaController::class, 'category']);
$router->get('/dualar/{id}', [DuaController::class, 'detail']);

// Esmaül Hüsna
$router->get('/esma', [EsmaController::class, 'index']);
$router->get('/esma/{id}', [EsmaController::class, 'detail']);

// Tasbih
$router->get('/tesbih', [TasbihController::class, 'index']);

// Khatim
$router->get('/hatim', [KhatimController::class, 'index']);

// Search
$router->get('/ara', [SearchController::class, 'index']);

// Qibla
$router->get('/kible', [QiblaController::class, 'index']);
$router->get('/kible/sapma', [QiblaController::class, 'declination']);

// Profile
$router->get('/profil', [ProfileController::class, 'index']);
$router->get('/profil/duzenle', [ProfileController::class, 'edit']);
$router->post('/profil/duzenle', [ProfileController::class, 'edit']);
$router->get('/profil/bildirimler', [ProfileController::class, 'notifications']);
$router->post('/profil/bildirimler', [ProfileController::class, 'notifications']);
$router->get('/profil/konum', [ProfileController::class, 'location']);
$router->get('/profil/guvenlik', [ProfileController::class, 'security']);
$router->get('/profil/gizlilik', [ProfileController::class, 'privacy']);
$router->get('/profil/hakkinda', [ProfileController::class, 'about']);
$router->get('/profil/gizlilik-politikasi', [ProfileController::class, 'privacyPolicy']);
$router->get('/profil/kullanim-sartlari', [ProfileController::class, 'terms']);
$router->get('/profil/geri-bildirim', [ProfileController::class, 'feedback']);
$router->post('/profil/geri-bildirim', [ProfileController::class, 'feedback']);
$router->get('/ayarlar', [ProfileController::class, 'settings']);
$router->post('/ayarlar', [ProfileController::class, 'settings']);

// Avatar serving
$router->get('/avatar/{filename}', [ProfileController::class, 'serveAvatar']);
