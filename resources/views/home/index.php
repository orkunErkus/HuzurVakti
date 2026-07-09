<div x-data="dashboard()" class="max-w-lg mx-auto px-4 py-6">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50 -mx-4 px-4 py-3 flex items-center justify-between mb-6">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <span class="font-bold text-emerald-800 text-lg">Huzur Vakti</span>
        </div>
        <button class="p-2 text-gray-600 hover:text-emerald-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </button>
    </header>

    <!-- Greeting -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-emerald-800">Esselamu Aleyküm</h1>
        <p class="text-gray-500 text-sm mt-2 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <?php echo e(date('d F Y')); ?>
            <span class="mx-2">•</span>
            <?php echo e($hijriDate); ?>
        </p>
    </div>

    <!-- Next Prayer Card -->
    <?php if ($nextPrayer): ?>
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-2xl shadow-xl p-6 mb-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-10 -mt-10"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-8 -mb-8"></div>
        <div class="relative">
            <p class="text-emerald-100 text-sm font-medium mb-2">Sıradaki Vakit</p>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-4xl font-bold"><?php echo e($nextPrayer['name'] ?? ''); ?></h2>
                    <p class="text-emerald-100 text-lg mt-1"><?php echo e($nextPrayer['time'] ?? ''); ?></p>
                </div>
                <div class="text-right">
                    <svg class="w-12 h-12 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="bg-emerald-800 bg-opacity-50 rounded-xl p-4">
                <p class="text-emerald-100 text-xs mb-2">Kalan Süre</p>
                <div class="flex items-center space-x-3 justify-center">
                    <div class="text-center">
                        <span class="countdown-digit text-3xl font-bold" x-text="hours">00</span>
                        <p class="text-emerald-200 text-xs">Saat</p>
                    </div>
                    <span class="text-2xl font-bold text-emerald-300">:</span>
                    <div class="text-center">
                        <span class="countdown-digit text-3xl font-bold" x-text="minutes">00</span>
                        <p class="text-emerald-200 text-xs">Dakika</p>
                    </div>
                    <span class="text-2xl font-bold text-emerald-300">:</span>
                    <div class="text-center">
                        <span class="countdown-digit text-3xl font-bold" x-text="seconds">00</span>
                        <p class="text-emerald-200 text-xs">Saniye</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Prayer Times -->
    <?php if (!empty($prayerTimes)): ?>
    <div class="bg-white rounded-2xl shadow-lg p-5 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="w-5 h-5 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Günlük Namaz Vakitleri
        </h3>
        <div class="space-y-3">
            <?php foreach($prayerTimes as $prayer): ?>
            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                <span class="text-gray-700 font-medium"><?php echo e($prayer['name']); ?></span>
                <span class="text-emerald-600 font-semibold"><?php echo e($prayer['time']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Daily Verse Card -->
    <?php if ($dailyVerse): ?>
    <div class="bg-white rounded-2xl shadow-lg p-5 mb-6 border-l-4 border-gold-400">
        <div class="flex items-start">
            <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800 mb-2">Günün ayeti</h3>
                <p class="text-gray-600 text-sm leading-relaxed mb-3 italic">
                    "<?php echo e($dailyVerse['text'] ?? ''); ?>"
                </p>
                <p class="text-gold-600 text-xs font-medium"><?php echo e($dailyVerse['surah_info'] ?? ''); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Daily Hadith Card -->
    <?php if ($dailyHadith): ?>
    <div class="bg-white rounded-2xl shadow-lg p-5 mb-6 border-l-4 border-emerald-400">
        <div class="flex items-start">
            <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800 mb-2">Günün hadisi</h3>
                <p class="text-gray-600 text-sm leading-relaxed mb-3">
                    <?php echo e($dailyHadith['text'] ?? ''); ?>
                </p>
                <p class="text-emerald-600 text-xs font-medium"><?php echo e($dailyHadith['source'] ?? ''); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Actions Grid -->
    <div class="mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Hızlı Erişim</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="/tesbih" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Tesbih</span>
                <span class="text-gray-500 text-xs mt-1">Zikir sayacı</span>
            </a>
            <a href="/hatim" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-gold-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Hatim</span>
                <span class="text-gray-500 text-xs mt-1">Kur'an okuma</span>
            </a>
            <a href="/kible" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Kıble</span>
                <span class="text-gray-500 text-xs mt-1">Kıble yönü</span>
            </a>
            <a href="/hadis" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-gold-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Hadis</span>
                <span class="text-gray-500 text-xs mt-1">Peygamberimiz</span>
            </a>
        </div>
    </div>
</div>

<script>
    function dashboard() {
        return {
            hours: '00',
            minutes: '00',
            seconds: '00',
            targetTime: new Date('<?php echo e($nextPrayer['datetime'] ?? date('Y-m-d H:i:s', strtotime('+1 hour'))); ?>'),

            init() {
                this.updateCountdown();
                setInterval(() => this.updateCountdown(), 1000);
            },

            updateCountdown() {
                const now = new Date();
                const diff = this.targetTime - now;

                if (diff <= 0) {
                    this.hours = '00';
                    this.minutes = '00';
                    this.seconds = '00';
                    return;
                }

                const h = Math.floor(diff / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                this.hours = h.toString().padStart(2, '0');
                this.minutes = m.toString().padStart(2, '0');
                this.seconds = s.toString().padStart(2, '0');
            }
        };
    }
</script>
