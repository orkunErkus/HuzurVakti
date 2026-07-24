<!-- Bottom Navigation Bar -->
<?php $showNav = !(isset($hideBottomNav) && $hideBottomNav); ?>
<?php if ($showNav): ?>
<nav x-data="{ active: '<?php echo e($bottomNavActive ?? 'home'); ?>' }" class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 dark:bg-gray-900 dark:border-gray-700 z-50 shadow-lg">
    <div class="max-w-lg mx-auto flex items-center justify-around py-3 px-0.5 text-[10px]">

        <!-- Ana Sayfa -->
        <a href="/" @click="active = 'home'"
           :class="active === 'home' ? 'text-primary' : 'text-gray-500'"
           class="flex flex-col items-center py-1 px-1 transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="mt-0.5 font-medium">Ana Sayfa</span>
        </a>

        <!-- Namaz -->
        <a href="/namaz" @click="active = 'prayer'"
           :class="active === 'prayer' ? 'text-primary' : 'text-gray-500'"
           class="flex flex-col items-center py-1 px-1 transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
            </svg>
            <span class="mt-0.5 font-medium">Namaz</span>
        </a>

        <!-- Kur'an -->
        <a href="/kuran" @click="active = 'quran'"
           :class="active === 'quran' ? 'text-primary' : 'text-gray-500'"
           class="flex flex-col items-center py-1 px-1 transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <span class="mt-0.5 font-medium">Kur'an</span>
        </a>

        <!-- Ara -->
        <a href="/ara" @click="active = 'search'"
           :class="active === 'search' ? 'text-primary' : 'text-gray-500'"
           class="flex flex-col items-center py-1 px-1 transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <span class="mt-0.5 font-medium">Ara</span>
        </a>

        <!-- Profil -->
        <a href="/profil" @click="active = 'profile'"
           :class="active === 'profile' ? 'text-primary' : 'text-gray-500'"
           class="flex flex-col items-center py-1 px-1 transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="mt-0.5 font-medium">Profil</span>
        </a>

    </div>
</nav>
<?php endif; ?>
