<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F7A5C">
    <title>Sayfa Bulunamadı | Huzur Vakti</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0F7A5C',
                        'primary-light': '#14a37f',
                        secondary: '#C9A227',
                        background: '#F7F8FA',
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-background font-inter text-gray-800 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center px-4">

        <!-- Illustration -->
        <div class="mb-8 relative" x-data="{ pulse: false }" x-init="setInterval(() => pulse = !pulse, 2000)">
            <div class="w-48 h-48 bg-primary/10 rounded-full flex items-center justify-center"
                 :class="pulse ? 'scale-105' : 'scale-100'"
                 style="transition: transform 0.5s ease;">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Error Code -->
        <h1 class="font-poppins text-8xl font-bold text-primary mb-2">404</h1>

        <!-- Error Message -->
        <h2 class="font-poppins text-2xl font-semibold text-gray-800 mb-2"><?php echo __('page_not_found'); ?></h2>
        <p class="text-gray-500 text-center max-w-md mb-8">
            <?php echo __('page_not_found_desc'); ?>
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-3">
            <a href="/" class="w-full sm:w-auto flex items-center justify-center px-6 py-3 bg-primary text-white font-medium rounded-xl hover:bg-primary-light transition-colors duration-200 shadow-lg shadow-primary/25">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <?php echo __('back_to_homepage'); ?>
            </a>
            <button onclick="history.back()" class="w-full sm:w-auto flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 font-medium rounded-xl hover:bg-gray-200 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <?php echo __('go_back'); ?>
            </button>
        </div>

    </div>

</body>
</html>
