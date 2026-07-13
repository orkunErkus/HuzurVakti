<?php

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/vendor/autoload.php';

session_start();

// Zaten kuruluysa ana sayfaya yönlendir
if (file_exists(ROOT_PATH . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
    $dotenv->load();
    if (!empty($_ENV['DB_HOST'])) {
        header('Location: /');
        exit;
    }
}

$success = '';
$error = '';
$installed = false;

// Form gönderildiyse kurulumu çalıştır
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = trim($_POST['db_host'] ?? '127.0.0.1');
    $dbPort = trim($_POST['db_port'] ?? '3306');
    $dbName = trim($_POST['db_name'] ?? 'huzur_vakti');
    $dbUser = trim($_POST['db_user'] ?? 'root');
    $dbPass = $_POST['db_pass'] ?? '';

    // PHP versiyon kontrolü
    if (version_compare(PHP_VERSION, '8.3.0', '<')) {
        $error = 'PHP 8.3 veya üzeri gerekli. Mevcut: ' . PHP_VERSION;
    } else {
        // Gerekli eklentiler kontrolü
        $requiredExtensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
        $missing = [];
        foreach ($requiredExtensions as $ext) {
            if (!extension_loaded($ext)) {
                $missing[] = $ext;
            }
        }

        if (!empty($missing)) {
            $error = 'Eksik PHP eklentileri: ' . implode(', ', $missing);
        } else {
            try {
                // Veritabanı bağlantısı
                $dsn = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
                $pdo = new PDO($dsn, $dbUser, $dbPass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]);

                // Veritabanı oluştur
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo->exec("USE `{$dbName}`");

                // Schema oluştur
                $schemaPath = ROOT_PATH . '/database/schema.sql';
                if (file_exists($schemaPath)) {
                    $schema = file_get_contents($schemaPath);
                    $pdo->exec($schema);
                }

                // .env oluştur
                $envContent = 'APP_NAME="Huzur Vakti"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_KEY=base64:' . base64_encode(random_bytes(32)) . "

DB_HOST={$dbHost}
DB_PORT={$dbPort}
DB_DATABASE={$dbName}
DB_USERNAME={$dbUser}
DB_PASSWORD={$dbPass}

JWT_SECRET=" . bin2hex(random_bytes(32)) . "
JWT_EXPIRY=900
JWT_REFRESH_EXPIRY=2592000

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls

FCM_SERVER_KEY=

RATE_LIMIT_MAX=60
RATE_LIMIT_WINDOW=60";

                file_put_contents(ROOT_PATH . '/.env', $envContent);

                // Seed verilerini çalıştır
                exec("php " . escapeshellarg(ROOT_PATH . '/database/seed.php') . " 2>&1", $output, $returnCode);

                // Admin kullanıcısı oluştur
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

                $stmt = $pdo->prepare(
                    "INSERT IGNORE INTO `users` (`uuid`, `full_name`, `email`, `password`, `role`, `status`, `language`, `theme`, `notification_enabled`, `email_verified_at`, `created_at`, `updated_at`)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $uuid,
                    'Süper Admin',
                    'admin@huzurvakti.com',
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

                $installed = true;
                $success = 'Kurulum başarıyla tamamlandı! Ana sayfaya yönlendiriliyorsunuz...';

            } catch (PDOException $e) {
                $error = 'Veritabanı hatası: ' . $e->getMessage();
            } catch (Exception $e) {
                $error = 'Beklenmeyen hata: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huzur Vakti - Kurulum</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        gold: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .install-bg {
            background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #065f46 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }
        .gold-gradient {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }
        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes successPop {
            0% { transform: scale(0.8); opacity: 0; }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); opacity: 1; }
        }
        .success-pop {
            animation: successPop 0.6s ease-out;
        }
    </style>
</head>
<body class="install-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-lg">
        <!-- Header -->
        <div class="text-center mb-8 fade-in">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full gold-gradient shadow-lg mb-4">
                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Huzur Vakti</h1>
            <p class="text-emerald-200 text-sm">Dijital İbadet Platformu - Kurulum Sihirbazı</p>
        </div>

        <!-- Installer Card -->
        <div class="glass-card rounded-2xl shadow-2xl p-8 fade-in">

            <?php if ($installed): ?>
                <!-- Başarılı Kurulum -->
                <div class="text-center success-pop">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 mb-4">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Kurulum Tamamlandı!</h2>
                    <p class="text-gray-600 mb-6"><?php echo e($success); ?></p>

                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-6 text-left">
                        <h3 class="font-semibold text-emerald-800 mb-2">Admin Giriş Bilgileri:</h3>
                        <div class="space-y-1 text-sm">
                            <p><span class="font-medium text-gray-700">E-posta:</span> <span class="text-emerald-700">admin@huzurvakti.com</span></p>
                            <p><span class="font-medium text-gray-700">Şifre:</span> <span class="text-emerald-700">Admin@123</span></p>
                        </div>
                    </div>

                    <div class="flex gap-3 justify-center">
                        <a href="/" class="inline-flex items-center px-6 py-3 gold-gradient text-white font-semibold rounded-xl hover:shadow-lg transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            Ana Sayfaya Git
                        </a>
                    </div>
                </div>

            <?php else: ?>
                <!-- Kurulum Formu -->
                <div class="text-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-1">Veritabanı Yapılandırması</h2>
                    <p class="text-gray-500 text-sm">Veritabanı bağlantı bilgilerinizi girin</p>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 fade-in">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-red-700 text-sm"><?php echo e($error); ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="installForm">
                    <div class="space-y-4">
                        <!-- Host -->
                        <div>
                            <label for="db_host" class="block text-sm font-medium text-gray-700 mb-1">Sunucu Adresi</label>
                            <input
                                type="text"
                                id="db_host"
                                name="db_host"
                                value="<?php echo e($dbHost ?? '127.0.0.1'); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-emerald-500 input-focus transition-all"
                                placeholder="127.0.0.1"
                                required
                            >
                        </div>

                        <!-- Port -->
                        <div>
                            <label for="db_port" class="block text-sm font-medium text-gray-700 mb-1">Port</label>
                            <input
                                type="text"
                                id="db_port"
                                name="db_port"
                                value="<?php echo e($dbPort ?? '3306'); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-emerald-500 input-focus transition-all"
                                placeholder="3306"
                                required
                            >
                        </div>

                        <!-- Database Name -->
                        <div>
                            <label for="db_name" class="block text-sm font-medium text-gray-700 mb-1">Veritabanı Adı</label>
                            <input
                                type="text"
                                id="db_name"
                                name="db_name"
                                value="<?php echo e($dbName ?? 'huzur_vakti'); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-emerald-500 input-focus transition-all"
                                placeholder="huzur_vakti"
                                required
                            >
                        </div>

                        <!-- Username -->
                        <div>
                            <label for="db_user" class="block text-sm font-medium text-gray-700 mb-1">Kullanıcı Adı</label>
                            <input
                                type="text"
                                id="db_user"
                                name="db_user"
                                value="<?php echo e($dbUser ?? 'root'); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-emerald-500 input-focus transition-all"
                                placeholder="root"
                                required
                            >
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="db_pass" class="block text-sm font-medium text-gray-700 mb-1">Şifre</label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="db_pass"
                                    name="db_pass"
                                    value="<?php echo e($dbPass ?? ''); ?>"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-emerald-500 input-focus transition-all pr-12"
                                    placeholder="••••••••"
                                >
                                <button
                                    type="button"
                                    onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-6">
                        <button
                            type="submit"
                            id="submitBtn"
                            class="w-full py-3 px-6 gold-gradient text-white font-semibold rounded-xl hover:shadow-lg transform hover:scale-[1.02] transition-all duration-300 flex items-center justify-center"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Yükle
                        </button>
                    </div>

                    <!-- Info -->
                    <div class="mt-4 text-center">
                        <p class="text-xs text-gray-400">
                            Veritabanı mevcut değilse otomatik olarak oluşturulacaktır.
                        </p>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6">
            <p class="text-emerald-200 text-xs">
                &copy; <?php echo date('Y'); ?> Huzur Vakti &mdash; v1.0.0
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('db_pass');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }

        document.getElementById('installForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<svg class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg> Kuruluyor... Lütfen bekleyin...';
        });
    </script>
</body>
</html>
