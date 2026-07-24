<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F7A5C">
    <title><?php echo __('access_denied'); ?> | <?php echo __('app_name'); ?></title>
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
        <div class="mb-8 relative">
            <div class="w-48 h-48 bg-red-50 rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
        </div>

        <!-- Error Code -->
        <h1 class="font-poppins text-8xl font-bold text-red-500 mb-2">403</h1>

        <!-- Error Message -->
        <h2 class="font-poppins text-2xl font-semibold text-gray-800 mb-2"><?php echo __('access_denied'); ?></h2>
        <p class="text-gray-500 text-center max-w-md mb-8"><?php echo __('access_denied_message'); ?></p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-3">
            <a href="/" class="w-full sm:w-auto flex items-center justify-center px-6 py-3 bg-primary text-white font-medium rounded-xl hover:bg-primary-light transition-colors duration-200 shadow-lg shadow-primary/25">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <?php echo __('back_to_homepage'); ?>
            </a>
            <a href="/giris" class="w-full sm:w-auto flex items-center justify-center px-6 py-3 bg-secondary text-white font-medium rounded-xl hover:bg-secondary-dark transition-colors duration-200 shadow-lg shadow-secondary/25">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                <?php echo __('login'); ?>
            </a>
        </div>

    </div>

</body>
</html>
