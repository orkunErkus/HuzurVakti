# Huzur Vakti - Deployment Build Script
# PowerShell ile deploy paketi hazırlar

$projectDir = "C:\nodejs-mysql\HuzurVakti"
$buildDir = "C:\nodejs-mysql\HuzurVakti\build"
$distDir = "C:\nodejs-mysql\HuzurVakti\dist"
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$zipName = "huzur-vakti-v1.0-$timestamp.zip"

Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  Huzur Vakti - Deployment Build" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

# 1. Temizlik
Write-Host "[1/6] Temizlik yapiliyor..." -ForegroundColor Yellow
if (Test-Path $buildDir) { Remove-Item $buildDir -Recurse -Force }
if (Test-Path $distDir) { Remove-Item $distDir -Recurse -Force }
New-Item -ItemType Directory -Path $buildDir -Force | Out-Null
New-Item -ItemType Directory -Path $distDir -Force | Out-Null

# 2. Klasor yapisi olustur
Write-Host "[2/6] Klasor yapisi olusturuluyor..." -ForegroundColor Yellow
$dirs = @(
    "$buildDir\app\Controllers\Admin",
    "$buildDir\app\Controllers\Api",
    "$buildDir\app\Core",
    "$buildDir\app\Helpers",
    "$buildDir\app\Middleware",
    "$buildDir\app\Models",
    "$buildDir\app\Repositories",
    "$buildDir\app\Services",
    "$buildDir\app\Validators",
    "$buildDir\config",
    "$buildDir\database",
    "$buildDir\public\css",
    "$buildDir\public\js",
    "$buildDir\public\images\icons",
    "$buildDir\public\icons",
    "$buildDir\resources\views\admin",
    "$buildDir\resources\views\auth",
    "$buildDir\resources\views\dua",
    "$buildDir\resources\views\errors",
    "$buildDir\resources\views\esma",
    "$buildDir\resources\views\hadith",
    "$buildDir\resources\views\home",
    "$buildDir\resources\views\khatim",
    "$buildDir\resources\views\layouts",
    "$buildDir\resources\views\partials",
    "$buildDir\resources\views\prayer",
    "$buildDir\resources\views\profile",
    "$buildDir\resources\views\qibla",
    "$buildDir\resources\views\quran",
    "$buildDir\resources\views\search",
    "$buildDir\resources\views\tasbih",
    "$buildDir\resources\css",
    "$buildDir\resources\js",
    "$buildDir\routes",
    "$buildDir\storage\cache",
    "$buildDir\storage\logs",
    "$buildDir\storage\uploads",
    "$buildDir\vendor"
)
foreach ($d in $dirs) {
    New-Item -ItemType Directory -Path $d -Force | Out-Null
}

# 3. Dosyalari kopyala
Write-Host "[3/6] Dosyalar kopyalaniyor..." -ForegroundColor Yellow

# App (Controllers, Core, Helpers, Middleware, Models, Repositories, Services, Validators)
$appDirs = @("Controllers", "Core", "Helpers", "Middleware", "Models", "Repositories", "Services", "Validators")
foreach ($d in $appDirs) {
    $src = "$projectDir\app\$d"
    $dst = "$buildDir\app\$d"
    if (Test-Path $src) {
        Copy-Item -Path "$src\*" -Destination $dst -Recurse -Force -ErrorAction SilentlyContinue
        Write-Host "  + app\$d" -ForegroundColor Gray
    }
}

# Config
Copy-Item -Path "$projectDir\config\*" -Destination "$buildDir\config" -Recurse -Force
Write-Host "  + config" -ForegroundColor Gray

# Database (migrations/install scripts)
Copy-Item -Path "$projectDir\database\*" -Destination "$buildDir\database" -Recurse -Force
Write-Host "  + database" -ForegroundColor Gray

# Public (web root - this is the document root)
Copy-Item -Path "$projectDir\public\*" -Destination "$buildDir\public" -Recurse -Force
Write-Host "  + public" -ForegroundColor Gray

# Resources (views, CSS, JS)
Copy-Item -Path "$projectDir\resources\views\*" -Destination "$buildDir\resources\views" -Recurse -Force
Copy-Item -Path "$projectDir\resources\css\*" -Destination "$buildDir\resources\css" -Recurse -Force -ErrorAction SilentlyContinue
Copy-Item -Path "$projectDir\resources\js\*" -Destination "$buildDir\resources\js" -Recurse -Force -ErrorAction SilentlyContinue
Write-Host "  + resources" -ForegroundColor Gray

# Routes
Copy-Item -Path "$projectDir\routes\*" -Destination "$buildDir\routes" -Recurse -Force
Write-Host "  + routes" -ForegroundColor Gray

# Vendor (PHP dependencies)
Copy-Item -Path "$projectDir\vendor\*" -Destination "$buildDir\vendor" -Recurse -Force
Write-Host "  + vendor" -ForegroundColor Gray

# Storage (logs, cache, uploads - empty dirs)
New-Item -ItemType Directory -Path "$buildDir\storage\cache" -Force | Out-Null
New-Item -ItemType Directory -Path "$buildDir\storage\logs" -Force | Out-Null
New-Item -ItemType Directory -Path "$buildDir\storage\uploads" -Force | Out-Null
Write-Host "  + storage (dirs only)" -ForegroundColor Gray

# 4. Root dosyalari
Write-Host "[4/6] Root dosyalari kopyalaniyor..." -ForegroundColor Yellow
$rootFiles = @(
    ".htaccess",
    "composer.json",
    "composer.lock",
    ".env"
)
foreach ($f in $rootFiles) {
    $src = "$projectDir\$f"
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination "$buildDir\$f" -Force
        Write-Host "  + $f" -ForegroundColor Gray
    }
}

# Create .env.production template
$envProd = @"
APP_NAME="Huzur Vakti"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_KEY=base64:GENERATE_NEW_KEY_HERE

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=huzur_vakti
DB_USERNAME=root
DB_PASSWORD=YOUR_DB_PASSWORD

JWT_SECRET=GENERATE_NEW_SECRET_HERE
JWT_EXPIRY=900
JWT_REFRESH_EXPIRY=2592000

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls

FCM_SERVER_KEY=

RATE_LIMIT_MAX=60
RATE_LIMIT_WINDOW=60
"@
Set-Content -Path "$buildDir\.env.example" -Value $envProd -Encoding UTF8
Write-Host "  + .env.example" -ForegroundColor Gray

# Create deployment .htaccess for public
$htaccess = @"
RewriteEngine On

# Return 404 for missing static assets instead of routing to PHP
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_URI} \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot|json|webp)$ [NC]
RewriteRule .* - [R=404,L]

# Handle Front Controller
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.php [QSA,L]

# Security Headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Prevent directory listing
Options -Indexes

# Protect sensitive files
<FilesMatch "\.(env|git|md|lock|log)$">
    Require all denied
</FilesMatch>

# Protect storage directory
<IfModule mod_rewrite.c>
    RewriteRule ^storage/ - [F,L]
</IfModule>
"@
Set-Content -Path "$buildDir\public\.htaccess" -Value $htaccess -Encoding UTF8
Write-Host "  + public/.htaccess (security)" -ForegroundColor Gray

# 5. Deployment rehberi olustur
Write-Host "[5/6] Deployment rehberi olusturuluyor..." -ForegroundColor Yellow

$readme = @"
=====================================
  HUZUR VAKTI v1.0 - DEPLOYMENT
=====================================

SERVER REQUIREMENTS:
- PHP 8.2+ (with extensions: pdo_mysql, mbstring, json, curl, openssl)
- MySQL 5.7+ or MariaDB 10.4+
- Apache with mod_rewrite (or Nginx)
- HTTPS recommended

INSTALLATION STEPS:
===================

1. UPLOAD FILES
   - Upload all files from this build folder to your server's web root
   - Example: /var/www/html/ or public_html/

2. CONFIGURE DATABASE
   - Create MySQL database: huzur_vakti
   - Import database schema:
     mysql -u root -p huzur_vakti < database/install.php
   - Or use the web installer: http://yourdomain.com/install

3. CONFIGURE ENVIRONMENT
   - Copy .env.example to .env
   - Edit .env file with your settings:
     * APP_URL=https://yourdomain.com
     * APP_KEY=(generate new: php -r "echo 'base64:'.base64_encode(random_bytes(32));")
     * DB_PASSWORD=your_database_password
     * JWT_SECRET=(generate new random string)

4. SET PERMISSIONS
   - storage/ directory: chmod 775
   - storage/logs/: chmod 777 (or 775 with proper ownership)
   - storage/cache/: chmod 777
   - storage/uploads/: chmod 775
   - .env file: chmod 640

5. CONFIGURE WEB SERVER

   Apache (.htaccess already included):
   - DocumentRoot should point to /public folder
   - Enable mod_rewrite

   Nginx config example:
   --------------------
   server {
       listen 80;
       server_name yourdomain.com;
       root /var/www/public;
       index index.php;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           fastcgi_pass unix:/run/php/php8.2-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.(env|git) {
           deny all;
       }
   }
   --------------------

6. START APPLICATION
   - Visit: http://yourdomain.com
   - Register first user (will be admin)
   - Login and start using!

DEFAULT CREDENTIALS:
- Register a new user on the website
- First user can be promoted to admin via database:
  UPDATE users SET role = 'admin' WHERE email = 'your@email.com';

IMPORTANT NOTES:
- Keep .env file secure and never commit to version control
- Regular backups of database recommended
- Clear storage/cache/ if you make changes
- Check storage/logs/ for error logs if issues occur

=====================================
  Made with PHP 8.2 + MySQL + Tailwind
=====================================
"@
Set-Content -Path "$buildDir\DEPLOY.txt" -Value $readme -Encoding UTF8
Write-Host "  + DEPLOY.txt" -ForegroundColor Gray

# 6. Zip olustur
Write-Host "[6/6] Zip dosyasi olusturuluyor..." -ForegroundColor Yellow
$zipPath = "$distDir\$zipName"

# Use .NET compression
Add-Type -Assembly System.IO.Compression.FileSystem
Add-Type -Assembly System.IO.Compression
$zip = [System.IO.Compression.ZipFile]::Open($zipPath, [System.IO.Compression.ZipArchiveMode]::Create)

function Add-ToZip($source, $root) {
    $files = Get-ChildItem $source -Recurse -File
    foreach ($file in $files) {
        $relativePath = $file.FullName.Substring($root.Length + 1)
        $entry = $zip.CreateEntry($relativePath, [System.IO.Compression.CompressionLevel]::Optimal)
        $writer = New-Object System.IO.StreamWriter($entry.Open())
        $writer.Write([System.IO.File]::ReadAllText($file.FullName))
        $writer.Close()
    }
}

Write-Host "  Adding files..." -ForegroundColor Gray
Add-ToZip "$buildDir" $buildDir

$zip.Dispose()

$zipSize = (Get-Item $zipPath).Length / 1MB
Write-Host ""
Write-Host "============================================" -ForegroundColor Green
Write-Host "  BUILD TAMAMLANDI!" -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Green
Write-Host ""
Write-Host "  Zip: $zipPath" -ForegroundColor White
Write-Host "  Boyut: $([math]::Round($zipSize, 2)) MB" -ForegroundColor White
Write-Host "  Dosya: $zipName" -ForegroundColor White
Write-Host ""
Write-Host "  Deploy: DEPLOY.txt dosyasini okuyun" -ForegroundColor Cyan
Write-Host ""
