<?php

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/vendor/autoload.php';

echo "╔══════════════════════════════════════════╗\n";
echo "║   HUZUR VAKTİ - Kurulum Scripti         ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

// =============================================
// 1. PHP VERSİYON KONTROLÜ
// =============================================
echo ">> PHP versiyonu kontrol ediliyor...\n";
if (version_compare(PHP_VERSION, '8.3.0', '<')) {
    echo "   ✘ HATA: PHP 8.3 veya üzeri gerekli. Mevcut: " . PHP_VERSION . "\n";
    exit(1);
}
echo "   ✔ PHP " . PHP_VERSION . " tespit edildi.\n\n";

// =============================================
// 2. GEREKLİ EKLENTİLER KONTROLÜ
// =============================================
echo ">> Gerekli PHP eklentileri kontrol ediliyor...\n";
$requiredExtensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
$missing = [];

foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "   ✔ {$ext} yüklü.\n";
    } else {
        echo "   ✘ {$ext} eksik!\n";
        $missing[] = $ext;
    }
}

if (!empty($missing)) {
    echo "\n   HATA: Eksik eklentiler: " . implode(', ', $missing) . "\n";
    exit(1);
}
echo "\n";

// =============================================
// 3. .ENV DOSYASI OKUMA
// =============================================
echo ">> .env dosyası okunuyor...\n";

$envPath = ROOT_PATH . '/.env';
$envExists = file_exists($envPath);

if ($envExists) {
    $dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
    $dotenv->load();
    echo "   ✔ .env dosyası yüklendi.\n";
} else {
    echo "   ! .env dosyası bulunamadı. Varsayılan değerler kullanılacak.\n";
}
echo "\n";

$dbHost = $_ENV['DB_HOST'] ?? '127.0.0.1';
$dbPort = $_ENV['DB_PORT'] ?? '3306';
$dbName = $_ENV['DB_DATABASE'] ?? 'huzur_vakti';
$dbUser = $_ENV['DB_USERNAME'] ?? 'root';
$dbPass = $_ENV['DB_PASSWORD'] ?? '';

echo "   Veritabanı bağlantı bilgileri:\n";
echo "   - Sunucu: {$dbHost}:{$dbPort}\n";
echo "   - Veritabanı: {$dbName}\n";
echo "   - Kullanıcı: {$dbUser}\n\n";

// =============================================
// 4. VERİTABANI BAĞLANTISI
// =============================================
echo ">> Veritabanına bağlanılıyor...\n";

try {
    $dsn = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    echo "   ✔ Veritabanı bağlantısı başarılı.\n\n";
} catch (PDOException $e) {
    echo "   ✘ HATA: Veritabanına bağlanılamadı!\n";
    echo "   Mesaj: " . $e->getMessage() . "\n";
    exit(1);
}

// =============================================
// 5. VERİTABANI OLUŞTURMA
// =============================================
echo ">> Veritabanı oluşturuluyor...\n";

try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");
    echo "   ✔ Veritabanı hazır.\n\n";
} catch (PDOException $e) {
    echo "   ✘ HATA: Veritabanı oluşturulamadı!\n";
    echo "   Mesaj: " . $e->getMessage() . "\n";
    exit(1);
}

// =============================================
// 6. ŞEMA OLUŞTURMA
// =============================================
echo ">> Tablolar oluşturuluyor (schema.sql)...\n";

$schemaPath = ROOT_PATH . '/database/schema.sql';
if (!file_exists($schemaPath)) {
    echo "   ✘ HATA: schema.sql dosyası bulunamadı!\n";
    exit(1);
}

$schema = file_get_contents($schemaPath);
$pdo->exec($schema);
echo "   ✔ Tüm tablolar oluşturuldu.\n\n";

// =============================================
// 7. SEED VERİLERİNİ YÜKLEME
// =============================================
echo ">> Seed verileri yükleniyor...\n";

// .env oluştur (yoksa)
if (!$envExists) {
    $envContent = 'APP_NAME="Huzur Vakti"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_KEY=base64:' . base64_encode(random_bytes(32)) . '

DB_HOST=' . $dbHost . '
DB_PORT=' . $dbPort . '
DB_DATABASE=' . $dbName . '
DB_USERNAME=' . $dbUser . '
DB_PASSWORD=' . $dbPass . '

JWT_SECRET=' . bin2hex(random_bytes(32)) . '
JWT_EXPIRY=900
JWT_REFRESH_EXPIRY=2592000

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls

FCM_SERVER_KEY=

RATE_LIMIT_MAX=60
RATE_LIMIT_WINDOW=60';

    file_put_contents($envPath, $envContent);
    echo "   ✔ .env dosyası oluşturuldu.\n";
}

// Seed çalıştır
$seedPath = ROOT_PATH . '/database/seed.php';
if (file_exists($seedPath)) {
    exec("php " . escapeshellarg($seedPath) . " 2>&1", $output, $returnCode);
    echo implode("\n", $output) . "\n";

    if ($returnCode !== 0) {
        echo "   ✘ UYARI: Seed verileri yüklenirken hata oluştu.\n";
    } else {
        echo "   ✔ Seed verileri başarıyla yüklendi.\n";
    }
} else {
    echo "   ✘ UYARI: seed.php dosyası bulunamadı, seed verileri atlanıyor.\n";
}
echo "\n";

// =============================================
// 8. ADMIN KULLANICI OLUŞTURMA
// =============================================
echo ">> Admin kullanıcısı oluşturuluyor...\n";

$adminEmail = 'admin@huzurvakti.com';
$adminPassword = password_hash('Admin@123', PASSWORD_ARGON2ID, [
    'memory_cost' => 65536,
    'time_cost' => 4,
    'threads' => 1,
]);

$uuid = sprintf(
    '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
    mt_rand(0, 0xffff), mt_rand(0, 0xffff),
    mt_rand(0, 0xffff),
    mt_rand(0, 0x0fff) | 0x4000,
    mt_rand(0, 0x3fff) | 0x8000,
    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
);

$now = date('Y-m-d H:i:s');

try {
    $stmt = $pdo->prepare(
        "INSERT IGNORE INTO `users` (`uuid`, `full_name`, `email`, `password`, `role`, `status`, `language`, `theme`, `notification_enabled`, `email_verified_at`, `created_at`, `updated_at`)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $uuid,
        'Süper Admin',
        $adminEmail,
        $adminPassword,
        'super_admin',
        'active',
        'tr',
        'light',
        1,
        $now,
        $now,
        $now,
    ]);

    if ($stmt->rowCount() > 0) {
        echo "   ✔ Admin kullanıcısı oluşturuldu.\n";
        echo "     E-posta: {$adminEmail}\n";
        echo "     Şifre: Admin@123\n";
    } else {
        echo "   ! Admin kullanıcısı zaten mevcut.\n";
    }
} catch (PDOException $e) {
    echo "   ✘ HATA: Admin kullanıcısı oluşturulamadı!\n";
    echo "   Mesaj: " . $e->getMessage() . "\n";
}
echo "\n";

// =============================================
// TAMAMLANDI
// =============================================
echo "╔══════════════════════════════════════════╗\n";
echo "║   Kurulum başarıyla tamamlandı!          ║\n";
echo "╠══════════════════════════════════════════╣\n";
echo "║   Admin Giriş:                           ║\n";
echo "║   E-posta: {$adminEmail}          ║\n";
echo "║   Şifre: Admin@123                       ║\n";
echo "║                                          ║\n";
echo "║   Uygulama: http://localhost:8000        ║\n";
echo "╚══════════════════════════════════════════╝\n";
