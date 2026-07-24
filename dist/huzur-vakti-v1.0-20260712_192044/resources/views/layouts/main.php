<!DOCTYPE html>
<html lang="tr">
<head>
    <script>
    (function(){var t=localStorage.getItem('theme_mode')||'system';var d=window.matchMedia('(prefers-color-scheme:dark)').matches;if(t==='dark'||(t==='system'&&d)){document.documentElement.classList.add('dark');}})();
    (function(){var s=localStorage.getItem('font_size');if(s){document.documentElement.style.fontSize=s+'px';}})();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0F7A5C">
    <meta name="description" content="Huzur Vakti - Namaz vakitleri, Kur'an-ı Kerim, dualar ve daha fazlası">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <?php if (isset($title)): ?>
        <title><?php echo e($title); ?> | Huzur Vakti</title>
    <?php else: ?>
        <title>Huzur Vakti</title>
    <?php endif; ?>

    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/icons/favicon-32x32.png?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/icons/favicon-32x32.png?v=2">
    <link rel="apple-touch-icon" sizes="192x192" href="/images/icons/icon-192x192.png?v=2">
    <link rel="apple-touch-icon" sizes="512x512" href="/images/icons/icon-512x512.png?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#0F7A5C',
                        'primary-light': '#14a37f',
                        'primary-dark': '#0b5e47',
                        secondary: '#C9A227',
                        'secondary-light': '#d4b54a',
                        'secondary-dark': '#a88620',
                        background: '#F7F8FA',
                        surface: '#FFFFFF',
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                        arabic: ['Noto Naskh Arabic', 'serif'],
                    },
                }
            }
        }
    </script>

    <link rel="stylesheet" href="/css/app.css">

    <style>[x-cloak] { display: none !important; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="/js/app.js"></script>
</head>
<body class="bg-background font-inter text-gray-800 antialiased dark:bg-gray-950 dark:text-gray-100">

    <div id="app" class="min-h-screen pb-24">
        <?php echo $content; ?>
    </div>

    <!-- Bottom Navigation Bar -->
    <?php $hideNav = isset($hideBottomNav) && $hideBottomNav; ?>
    <?php if (!$hideNav): ?>
    <nav x-data="{ active: '<?php echo e($activeTab ?? 'home'); ?>' }" class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 dark:bg-gray-900 dark:border-gray-700 z-50 shadow-lg">
        <div class="max-w-lg mx-auto flex items-center justify-around py-2 px-1">

            <!-- Ana Sayfa -->
            <a href="/" @click="active = 'home'"
               :class="active === 'home' ? 'text-primary' : 'text-gray-500'"
               class="flex flex-col items-center py-1 px-3 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Ana Sayfa</span>
            </a>

            <!-- Namaz -->
            <a href="/namaz" @click="active = 'prayer'"
               :class="active === 'prayer' ? 'text-primary' : 'text-gray-500'"
               class="flex flex-col items-center py-1 px-3 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Namaz</span>
            </a>

            <!-- Kur'an -->
            <a href="/kuran" @click="active = 'quran'"
               :class="active === 'quran' ? 'text-primary' : 'text-gray-500'"
               class="flex flex-col items-center py-1 px-3 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Kur'an</span>
            </a>

            <!-- Ara -->
            <a href="/ara" @click="active = 'search'"
               :class="active === 'search' ? 'text-primary' : 'text-gray-500'"
               class="flex flex-col items-center py-1 px-3 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Ara</span>
            </a>

            <!-- Profil -->
            <a href="/profil" @click="active = 'profile'"
               :class="active === 'profile' ? 'text-primary' : 'text-gray-500'"
               class="flex flex-col items-center py-1 px-3 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Profil</span>
            </a>

        </div>
    </nav>
    <?php endif; ?>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').then(function(registration) {
                    console.log('ServiceWorker_registration successful');
                }).catch(function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
</body>
</html>
