<?php $bottomNavActive = 'home'; ?>
<div x-data="dashboard()" class="max-w-lg mx-auto px-4 py-6">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-50 -mx-4 px-4 py-3 flex items-center justify-between mb-6">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <span class="font-bold text-emerald-800 dark:text-emerald-200 text-lg"><?php echo __('app_name'); ?></span>
        </div>
        <a href="/namaz" class="text-sm text-emerald-600 dark:text-emerald-400 font-medium flex items-center gap-1">
            <?php echo __('prayer_times'); ?>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </header>

    <!-- Clock Card -->
    <div class="bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 rounded-3xl shadow-2xl p-6 mb-6 text-white relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-40 h-40 bg-white opacity-5 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-white opacity-5 rounded-full -ml-12 -mb-12"></div>
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 400 200" fill="none">
                <circle cx="350" cy="50" r="80" stroke="white" stroke-width="0.5"/>
                <circle cx="350" cy="50" r="60" stroke="white" stroke-width="0.5"/>
                <circle cx="350" cy="50" r="40" stroke="white" stroke-width="0.5"/>
                <path d="M0 150 Q100 100 200 150 T400 150" stroke="white" stroke-width="0.5" fill="none"/>
            </svg>
        </div>

        <div class="relative">
            <!-- Greeting -->
            <div class="mb-4">
                <h1 class="text-2xl font-bold">Esselamu Aleyküm</h1>
                <p class="text-emerald-100 text-sm mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-1 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span x-text="currentDate"><?php echo e(date('d F Y')); ?></span>
                    <span class="mx-2 opacity-50">•</span>
                    <span class="text-emerald-200"><?php echo e($hijriDate); ?></span>
                </p>
            </div>

            <!-- Countdown Display -->
            <div x-show="nextPrayer">
                <div class="bg-white/15 backdrop-blur-sm rounded-2xl px-5 py-5 border border-white/10 mb-4">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <div class="text-emerald-200 text-xs font-medium tracking-wide mb-1"><?php echo __('next_prayer'); ?></div>
                            <div class="text-3xl font-black" x-text="nextPrayer?.name || '--'"></div>
                        </div>
                        <div class="text-right">
                            <div class="text-emerald-200 text-xs font-medium tracking-wide mb-1"><?php echo __('prayer'); ?></div>
                            <div class="text-2xl font-bold font-mono" x-text="nextPrayer?.time || '--:--'"></div>
                        </div>
                    </div>

                    <!-- Kerahat Uyarısı -->
                    <template x-if="isNextPrayerInKerahat()">
                        <div class="mb-3 p-2 bg-amber-500/20 border border-amber-400/30 rounded-lg flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="text-amber-200 text-xs font-medium">⚠ Kerahat vakti: <span class="font-bold" x-text="getKerahatForNextPrayer()"></span></span>
                        </div>
                    </template>

                    <!-- Progress Bar -->
                    <div class="w-full bg-white/10 rounded-full h-2 mb-3">
                        <div class="bg-white/70 h-2 rounded-full transition-all duration-1000" :style="`width: ${countdownProgress}%`"></div>
                    </div>

                    <div class="flex items-center justify-center gap-1.5">
                        <span class="text-emerald-200 text-sm"><?php echo __('time_remaining'); ?>:</span>
                        <span class="text-4xl font-black font-mono tracking-wider" x-text="countdownMinutes">--:--</span>
                    </div>
                </div>

                <!-- Mini Prayer Timeline -->
                <div class="grid grid-cols-6 gap-1">
                    <template x-for="(prayer, i) in todayTimes" :key="prayer.name">
                        <div class="text-center py-2 rounded-xl transition-all"
                            :class="{
                                'bg-white/20 border border-white/30': prayer.status === 'current',
                                'bg-white/10': prayer.status === 'next',
                                'opacity-40': prayer.status === 'past'
                            }">
                            <div class="text-[10px] text-emerald-200 truncate" x-text="prayer.name.substring(0,3)"></div>
                            <div class="text-xs font-bold font-mono mt-0.5" x-text="prayer.time.substring(0,5)"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Loading -->
            <div x-show="loading" class="text-center py-4">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-2 border-white/30 border-t-white mb-2"></div>
                <p class="text-emerald-200 text-sm"><?php echo __('prayer_times'); ?>...</p>
            </div>

            <!-- No prayer data yet -->
            <div x-show="!nextPrayer && !loading" class="text-center py-4">
                <p class="text-emerald-200 text-sm"><?php echo __('location'); ?></p>
            </div>
        </div>
    </div>

    <!-- Location Selector -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-4 mb-6">
        <div class="flex items-center gap-2 mb-3">
            <div class="w-9 h-9 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <span class="font-semibold text-gray-800 dark:text-gray-100 text-sm"><?php echo __('location'); ?></span>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <select x-model="selectedKey" @change="onProvinceChange()"
                class="px-3 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none dark:text-white">
                <option value=""><?php echo __('city'); ?>...</option>
                <template x-for="p in provinceList" :key="p.key">
                    <option :value="p.key" x-text="p.name"></option>
                </template>
            </select>
            <select x-model="selectedDistrict" @change="onDistrictChange()"
                class="px-3 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none dark:text-white"
                :disabled="!selectedKey">
                <option value=""><?php echo __('district'); ?>...</option>
                <template x-for="d in districtList" :key="d">
                    <option :value="d" x-text="d"></option>
                </template>
            </select>
        </div>
        <div class="flex items-center gap-2 mt-2">
            <button @click="getGPSLocation()" :disabled="gpsLoading" class="flex-1 text-emerald-600 dark:text-emerald-400 text-xs font-medium flex items-center justify-center gap-1 py-1.5 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 rounded-lg transition">
                <svg x-show="!gpsLoading" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                <svg x-show="gpsLoading" class="animate-spin w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span x-text="gpsLoading ? 'Aranıyor...' : 'GPS'"></span>
            </button>
        </div>
    </div>

    <!-- No Location Prompt -->
    <div x-show="!selectedCity && !loading" class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 border border-amber-200 dark:border-amber-700 rounded-2xl p-5 mb-6 text-center">
        <div class="w-14 h-14 bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-amber-500 dark:text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
        </div>
        <p class="text-amber-800 dark:text-amber-200 font-semibold text-sm"><?php echo __('next_prayer'); ?></p>
        <p class="text-amber-600 dark:text-amber-400 text-xs mt-1"><?php echo __('location'); ?></p>
    </div>

    <!-- Prayer Times -->
    <div x-show="todayTimes.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-5 py-3 flex items-center justify-between">
            <h3 class="font-semibold text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Namaz Vakitleri
            </h3>
            <a href="/namaz" class="text-emerald-100 text-xs font-medium flex items-center gap-1 hover:text-white transition">
                <?php echo __('prayer_times'); ?>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="p-4">
            <div class="space-y-1">
                <template x-for="prayer in todayTimes" :key="prayer.name">
                    <div class="flex items-center justify-between py-2.5 px-3 rounded-xl transition-all duration-300"
                        :class="{
                            'bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-700 shadow-sm': prayer.status === 'current',
                            'bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700': prayer.status === 'next',
                            'opacity-50': prayer.status === 'past'
                        }">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold"
                                :class="{
                                    'bg-emerald-500 text-white': prayer.status === 'current',
                                    'bg-amber-400 text-white': prayer.status === 'next',
                                    'bg-gray-100 dark:bg-gray-700 text-gray-400 dark:text-gray-500': prayer.status === 'past',
                                    'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400': prayer.status === 'future'
                                }" x-text="prayer.name.charAt(0)"></div>
                            <span class="font-medium text-sm"
                                :class="{'text-emerald-700 dark:text-emerald-300': prayer.status === 'current', 'text-amber-700 dark:text-amber-300': prayer.status === 'next', 'text-gray-800 dark:text-gray-100': true}"
                                x-text="prayer.name"></span>
                            <span x-show="prayer.status === 'current'" class="text-[10px] bg-emerald-500 text-white px-1.5 py-0.5 rounded-full font-semibold">ŞU AN</span>
                            <span x-show="prayer.status === 'next'" class="text-[10px] bg-amber-400 text-white px-1.5 py-0.5 rounded-full font-semibold">SIRADAKİ</span>
                        </div>
                        <span class="font-bold font-mono text-sm"
                            :class="{'text-emerald-600 dark:text-emerald-400': prayer.status === 'current', 'text-amber-600 dark:text-amber-400': prayer.status === 'next', 'text-gray-400 dark:text-gray-500': prayer.status === 'past', 'text-gray-700 dark:text-gray-200': prayer.status === 'future'}"
                            x-text="prayer.time"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Daily Verse Card -->
    <?php if ($dailyVerse): ?>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 mb-6 border-l-4 border-gold-400">
        <div class="flex items-start">
            <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-2"><?php echo __('daily_verse'); ?></h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-3 italic">
                    "<?php echo e($dailyVerse['text'] ?? ''); ?>"
                </p>
                <p class="text-gold-600 text-xs font-medium"><?php echo e($dailyVerse['surah_info'] ?? ''); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Daily Hadith Card -->
    <?php if ($dailyHadith): ?>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 mb-6 border-l-4 border-emerald-400">
        <div class="flex items-start">
            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-2"><?php echo __('daily_hadith'); ?></h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-3">
                    <?php echo e($dailyHadith['text'] ?? ''); ?>
                </p>
                <p class="text-emerald-600 dark:text-emerald-400 text-xs font-medium"><?php echo e($dailyHadith['source'] ?? ''); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Actions Grid -->
    <div class="mb-6">
        <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4"><?php echo __('quick_access'); ?></h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="/tesbih" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800 dark:text-gray-100"><?php echo __('tasbih'); ?></span>
                <span class="text-gray-500 dark:text-gray-400 text-xs mt-1"><?php echo __('tasbih_counter'); ?></span>
            </a>
            <a href="/hatim" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-gold-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800 dark:text-gray-100"><?php echo __('khatim'); ?></span>
                <span class="text-gray-500 dark:text-gray-400 text-xs mt-1"><?php echo __('quran_reading'); ?></span>
            </a>
            <a href="/kible" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800 dark:text-gray-100"><?php echo __('qibla'); ?></span>
                <span class="text-gray-500 dark:text-gray-400 text-xs mt-1"><?php echo __('qibla_direction'); ?></span>
            </a>
            <a href="/hadis" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-gold-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800 dark:text-gray-100"><?php echo __('hadith'); ?></span>
                <span class="text-gray-500 dark:text-gray-400 text-xs mt-1"><?php echo __('hadiths'); ?></span>
            </a>
        </div>
    </div>

    <!-- GPS Result Popup -->
    <div x-show="gpsResult" x-transition.duration.200
         class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="fixed inset-0 bg-black/30" @click="gpsResult = ''"></div>
        <div class="bg-white rounded-2xl w-full max-w-sm p-6 relative z-10 shadow-xl text-center">
            <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Konum Bulundu</h3>
            <p class="text-gray-500 text-sm mb-6" x-text="gpsResult"></p>
            <button @click="gpsResult = ''"
                    class="w-full bg-emerald-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-emerald-700 transition-colors">
                Tamam
            </button>
        </div>
    </div>
</div>

<script>
    const MONTHS_TR = ['Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];
    const DAYS_TR = ['Pazar','Pazartesi','Salı','Çarşamba','Perşembe','Cuma','Cumartesi'];

    function formatDeviceDate(d) {
        return d.getDate() + ' ' + MONTHS_TR[d.getMonth()] + ' ' + d.getFullYear() + ', ' + DAYS_TR[d.getDay()];
    }

    function toAsciiKey(str) {
        return (str || '').replace(/İ/g,'I').replace(/ı/g,'I').replace(/Ş/g,'S').replace(/ş/g,'S').replace(/Ç/g,'C').replace(/ç/g,'C').replace(/Ö/g,'O').replace(/ö/g,'O').replace(/Ü/g,'U').replace(/ü/g,'U').replace(/Ğ/g,'G').replace(/ğ/g,'G').toUpperCase();
    }

    function dashboard() {
        return {
            currentDate: '',
            provinceList: [],
            districtList: [],
            selectedKey: '',
            selectedDistrict: '',
            selectedCity: null,
            locationName: '',
            todayTimes: [],
            todayKerahat: [],
            nextPrayer: null,
            nextPrayerInKerahat: false,
            kerahatWarning: '',
            allPrayerData: [],
            loading: false,
            gpsLoading: false,
            gpsResult: '',
            countdownMinutes: '--',
            countdownProgress: 0,
            countdownInterval: null,

            async init() {
                this.updateDate();
                setInterval(() => this.updateDate(), 60000);

                try {
                    const res = await fetch('/data/turkey-locations.json');
                    const data = await res.json();
                    this.provinceList = Object.keys(data).map(k => ({
                        key: k,
                        name: data[k].name,
                        districts: data[k].districts
                    })).sort((a, b) => a.name.localeCompare(b.name, 'tr'));
                } catch (e) {}

                const saved = localStorage.getItem('huzur_location');
                if (saved && this.provinceList.length > 0) {
                    try {
                        const loc = JSON.parse(saved);
                        if (!loc.id) return;
                        this.selectedKey = loc.key || '';
                        const found = this.provinceList.find(p => p.key === this.selectedKey);
                        if (found) {
                            this.districtList = found.districts;
                            this.districtList = [...this.districtList];
                        }
                        this.selectedCity = { id: loc.id, city: loc.name, region: loc.district };
                        this.locationName = loc.name + ' / ' + loc.district;
                        setTimeout(() => {
                            this.selectedDistrict = loc.district || '';
                            this.fetchPrayerTimes();
                        }, 50);
                    } catch (e) {}
                }
            },

            updateDate() {
                this.currentDate = formatDeviceDate(new Date());
            },

            saveLocation() {
                const found = this.selectedKey ? this.provinceList.find(p => p.key === this.selectedKey) : null;
                if (this.selectedCity?.id) {
                    localStorage.setItem('huzur_location', JSON.stringify({
                        key: this.selectedKey,
                        name: found?.name || this.selectedCity?.city || this.selectedKey,
                        district: this.selectedDistrict,
                        id: this.selectedCity.id
                    }));
                }
            },

            onProvinceChange() {
                this.selectedDistrict = '';
                this.selectedCity = null;
                this.todayTimes = [];
                this.nextPrayer = null;
                const found = this.provinceList.find(p => p.key === this.selectedKey);
                this.districtList = found ? found.districts : [];
                this.saveLocation();
            },

            async onDistrictChange() {
                if (!this.selectedKey || !this.selectedDistrict) return;
                this.loading = true;
                const found = this.provinceList.find(p => p.key === this.selectedKey);
                if (found) {
                    try {
                        const res = await fetch('/api/v1/diyanet/search?q=' + encodeURIComponent(found.name + ' ' + this.selectedDistrict));
                        const data = await res.json();
                        if (data.data && data.data.length > 0) {
                            const loc = data.data.find(d => toAsciiKey(d.city) === this.selectedKey) || data.data[0];
                            this.selectedCity = loc;
                            this.locationName = loc.city + ' / ' + (loc.region || this.selectedDistrict);
                            this.saveLocation();
                            this.fetchPrayerTimes();
                            return;
                        }
                    } catch (e) {}
                }
                this.loading = false;
            },

            getGPSLocation() {
                if (!navigator.geolocation) { alert('Konum desteği bulunamadı.'); return; }
                this.gpsLoading = true;
                this.gpsResult = '';
                navigator.geolocation.getCurrentPosition(
                    async (pos) => {
                        try {
                            const geoRes = await fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + pos.coords.latitude + '&lon=' + pos.coords.longitude + '&accept-language=tr', {
                                headers: { 'User-Agent': 'HuzurVakti/1.0' }
                            });
                            const geoData = await geoRes.json();
                            const addr = geoData.address || {};
                            const city = addr.province || addr.city || addr.state || '';
                            const district = addr.town || addr.city_district || addr.county || addr.village || '';
                            if (!city) { this.gpsLoading = false; alert('Konum bulunamadı.'); return; }

                            const key = toAsciiKey(city);
                            const found = this.provinceList.find(p => p.key === key);
                            if (!found) { this.gpsLoading = false; alert('Bu şehir listede bulunamadı.'); return; }

                            this.selectedKey = key;
                            this.districtList = found.districts;

                            let ilce = '';
                            if (district) {
                                ilce = found.districts.find(d => toAsciiKey(d) === toAsciiKey(district))
                                    || found.districts.find(d => toAsciiKey(d).includes(toAsciiKey(district)) || toAsciiKey(district).includes(toAsciiKey(d)))
                                    || '';
                            }
                            this.selectedDistrict = ilce || (found.districts.length > 0 ? found.districts[0] : '');

                            try {
                                const searchRes = await fetch('/api/v1/diyanet/search?q=' + encodeURIComponent(found.name + ' ' + this.selectedDistrict));
                                const searchData = await searchRes.json();
                                if (searchData.data && searchData.data.length > 0) {
                                    const loc = searchData.data.find(d => toAsciiKey(d.city) === key) || searchData.data[0];
                                    this.selectedCity = loc;
                                    this.locationName = loc.city + ' / ' + (loc.region || this.selectedDistrict);
                                }
                            } catch (e) {}

                            localStorage.setItem('huzur_location', JSON.stringify({
                                key: key,
                                name: found.name,
                                district: this.selectedDistrict,
                                id: this.selectedCity?.id || 0
                            }));

                            this.fetchPrayerTimes();

                            fetch('/api/v1/profile/location', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ city: found.name, district: this.selectedDistrict })
                            }).catch(() => {});

                            this.gpsLoading = false;
                            this.gpsResult = found.name + ' / ' + this.selectedDistrict;
                            setTimeout(() => { this.gpsResult = ''; }, 3000);
                        } catch (e) {
                            this.gpsLoading = false;
                            alert('Konum alınamadı: ' + e.message);
                        }
                    },
                    () => {
                        this.gpsLoading = false;
                        alert('Konum izni reddedildi.');
                    }
                );
            },

            fetchPrayerTimes() {
                if (!this.selectedCity || !this.selectedCity.id) { this.loading = false; return; }
                this.loading = true;

                fetch('/api/v1/diyanet/prayertimes?location_id=' + this.selectedCity.id)
                    .then(r => r.json())
                    .then(data => {
                        this.allPrayerData = data.data || [];
                        this.processTodayTimes();
                        this.loading = false;
                    })
                    .catch(() => { this.loading = false; });
            },

            processTodayTimes() {
                const now = new Date();
                const today = now.getFullYear() + '-' +
                    String(now.getMonth() + 1).padStart(2, '0') + '-' +
                    String(now.getDate()).padStart(2, '0');
                const todayData = this.allPrayerData.find(d => d.date && d.date.substring(0, 10) === today);
                if (!todayData) { this.todayTimes = []; return; }

                const prayerMap = [
                    { key: 'fajr', name: 'İmsak' },
                    { key: 'sun', name: 'Güneş' },
                    { key: 'dhuhr', name: 'Öğle' },
                    { key: 'asr', name: 'İkindi' },
                    { key: 'maghrib', name: 'Akşam' },
                    { key: 'isha', name: 'Yatsı' }
                ];

                const currentMinutes = now.getHours() * 60 + now.getMinutes();
                let nextFound = false;

                this.todayTimes = prayerMap.map(p => {
                    const time = todayData[p.key];
                    if (!time) return { name: p.name, time: '--:--', status: 'future', totalMinutes: 9999 };
                    const [h, m] = time.split(':').map(Number);
                    const prayerMinutes = h * 60 + m;
                    let status = 'past';
                    if (prayerMinutes < currentMinutes) status = 'past';
                    else if (prayerMinutes === currentMinutes) status = 'current';
                    else if (!nextFound) { status = 'next'; nextFound = true; }
                    else status = 'future';
                    return { name: p.name, time, status, totalMinutes: prayerMinutes };
                });

                let next = this.todayTimes.find(p => p.status === 'next' || p.status === 'current');

                if (!next) {
                    const tomorrow = new Date(now);
                    tomorrow.setDate(tomorrow.getDate() + 1);
                    const tomorrowStr = tomorrow.getFullYear() + '-' +
                        String(tomorrow.getMonth() + 1).padStart(2, '0') + '-' +
                        String(tomorrow.getDate()).padStart(2, '0');
                    const tomorrowData = this.allPrayerData.find(d => d.date && d.date.substring(0, 10) === tomorrowStr);
                    if (tomorrowData && tomorrowData.fajr) {
                        const [h, m] = tomorrowData.fajr.split(':').map(Number);
                        next = { name: 'İmsak', time: tomorrowData.fajr, status: 'next', totalMinutes: h * 60 + m, isTomorrow: true };
                    }
                }

                this.nextPrayer = next || null;

                // Kerahat vakitlerini hesapla
                this.todayKerahat = this.calculateKerahat(todayData);

                // Check if next prayer is in kerahat
                this.checkKerahatForNextPrayer();

                this.startCountdown();
            },

            checkKerahatForNextPrayer() {
                if (!this.nextPrayer || !this.todayKerahat.length) {
                    this.nextPrayerInKerahat = false;
                    this.kerahatWarning = '';
                    return;
                }

                const nextPrayerTime = this.nextPrayer.time;
                const [h, m] = nextPrayerTime.split(':').map(Number);
                const nextPrayerMinutes = h * 60 + m;

                for (const k of this.todayKerahat) {
                    const [kh, km] = k.time.split(':').map(Number);
                    const kerahatMinutes = kh * 60 + km;
                    
                    // Check if next prayer time is within ~30 minutes before kerahat
                    // or if kerahat time is the next prayer itself
                    if (kerahatMinutes >= nextPrayerMinutes && kerahatMinutes <= nextPrayerMinutes + 30) {
                        this.nextPrayerInKerahat = true;
                        this.kerahatWarning = k.name;
                        return;
                    }
                    // Also check if the kerahat time IS the next prayer (e.g., sunrise = kerahat)
                    if (kerahatMinutes === nextPrayerMinutes) {
                        this.nextPrayerInKerahat = true;
                        this.kerahatWarning = k.name;
                        return;
                    }
                }
                this.nextPrayerInKerahat = false;
                this.kerahatWarning = '';
            },

            isNextPrayerInKerahat() {
                return this.nextPrayerInKerahat;
            },

            getKerahatForNextPrayer() {
                return this.kerahatWarning;
            },

            calculateKerahat(data) {
                const kerahat = [];

                // 1. Gunes dogusu (Israk) - Gunes + ~18 dk
                if (data.sun) {
                    const [h, m] = data.sun.split(':').map(Number);
                    const sunriseMin = h * 60 + m;
                    const ishrakMin = sunriseMin + 18;
                    const ishrakH = Math.floor(ishrakMin / 60) % 24;
                    const ishrakM = ishrakMin % 60;
                    kerahat.push({
                        name: 'Gunes Dogusu (Israk)',
                        time: String(ishrakH).padStart(2,'0') + ':' + String(ishrakM).padStart(2,'0'),
                        desc: 'Namaz kilmak kerahattir (gunes tam dogana kadar)'
                    });
                }

                // 2. Gunes tam tepeden gecisi (Istiva) - Ogle - ~12 dk
                if (data.dhuhr) {
                    const [h, m] = data.dhuhr.split(':').map(Number);
                    const dhuhrMin = h * 60 + m;
                    const istivaMin = dhuhrMin - 12;
                    const istivaH = Math.floor(istivaMin / 60) % 24;
                    const istivaM = istivaMin % 60;
                    kerahat.push({
                        name: 'Gunes Tepeden Gecisi (Istiva)',
                        time: String(istivaH).padStart(2,'0') + ':' + String(istivaM).padStart(2,'0'),
                        desc: 'Namaz kilmak kerahattir (gol tam dikene kadar)'
                    });
                }

                // 3. Gunes batisi (Aksam kerahat) - Aksam - ~18 dk
                if (data.maghrib) {
                    const [h, m] = data.maghrib.split(':').map(Number);
                    const maghribMin = h * 60 + m;
                    const kerahatMin = maghribMin - 18;
                    const kerahatH = Math.floor(kerahatMin / 60) % 24;
                    const kerahatM = kerahatMin % 60;
                    kerahat.push({
                        name: 'Gunes Batisi Yakini',
                        time: String(kerahatH).padStart(2,'0') + ':' + String(kerahatM).padStart(2,'0'),
                        desc: 'Namaz kilmak kerahattir (gunes batana kadar)'
                    });
                }

                return kerahat;
            },

            startCountdown() {
                if (this.countdownInterval) clearInterval(this.countdownInterval);

                const update = () => {
                    if (!this.nextPrayer) {
                        this.countdownMinutes = '--';
                        this.countdownProgress = 0;
                        return;
                    }

                    const now = new Date();
                    const currentSeconds = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
                    const targetSeconds = this.nextPrayer.totalMinutes * 60;

                    let remainingSec;
                    if (this.nextPrayer.isTomorrow) {
                        remainingSec = (24 * 3600 - currentSeconds) + targetSeconds;
                    } else {
                        remainingSec = targetSeconds - currentSeconds;
                    }

                    if (remainingSec <= 0) {
                        this.processTodayTimes();
                        return;
                    }

                    const remMin = Math.floor(remainingSec / 60);
                    const remH = Math.floor(remMin / 60);
                    const remM = remMin % 60;
                    this.countdownMinutes = remH + ':' + String(remM).padStart(2, '0');

                    const prevPrayer = [...this.todayTimes].reverse().find(p => p.totalMinutes < 9999);
                    if (this.nextPrayer.isTomorrow) {
                        const prevSec = prevPrayer ? prevPrayer.totalMinutes * 60 : 0;
                        const totalSec = (24 * 3600 - prevSec) + targetSeconds;
                        const elapsed = totalSec - remainingSec;
                        this.countdownProgress = Math.min(Math.max((elapsed / totalSec) * 100, 0), 100);
                    } else {
                        const prevSec = prevPrayer ? prevPrayer.totalMinutes * 60 : targetSeconds - 3600;
                        const totalSec = targetSeconds - prevSec;
                        const elapsed = totalSec - remainingSec;
                        this.countdownProgress = Math.min(Math.max((elapsed / totalSec) * 100, 0), 100);
                    }
                };

                update();
                this.countdownInterval = setInterval(update, 1000);
            }
        };
    }
</script>
