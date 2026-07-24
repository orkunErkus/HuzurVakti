<?php
/**
 * Profil Sayfası
 * @var array $user
 * @var array $settings
 * @var array $stats
 * @var array $recentActivity
 */
$bottomNavActive = 'profile';
?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-20" x-data="profileApp()">

    <!-- Header -->
    <div class="bg-emerald-600 text-white px-4 pt-6 pb-16 rounded-b-3xl shadow-lg">
        <div class="max-w-lg mx-auto text-center">
            <div class="relative inline-block mb-4">
                <?php if(!empty($user['avatar'])): ?>
                    <img
                        src="<?php echo e($user['avatar']); ?>"
                        alt="<?php echo e($user['full_name']); ?>"
                        class="w-20 h-20 rounded-full object-cover border-4 border-white/20"
                    />
                <?php else: ?>
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center border-4 border-white/20">
                        <span class="text-3xl font-bold">
                            <?php echo e(mb_substr($user['full_name'] ?? 'K', 0, 1)); ?>
                        </span>
                    </div>
                <?php endif; ?>
                <a href="/profil/duzenle" class="absolute bottom-0 right-0 w-7 h-7 bg-white rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </a>
            </div>
            <h1 class="text-xl font-bold"><?php echo e($user['full_name'] ?? 'Kullanıcı'); ?></h1>
            <p class="text-emerald-100 text-sm mt-1"><?php echo e($user['email'] ?? ''); ?></p>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 -mt-8">

        <!-- Settings Cards -->
        <div class="space-y-3">

            <!-- Profil Bilgileri -->
            <a href="/profil/duzenle"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('profile_info'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('full_name'); ?>, <?php echo __('email'); ?>, <?php echo __('phone'); ?></p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Bildirimler -->
            <a href="/profil/bildirimler"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('notifications'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('prayer_notification_desc'); ?></p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Tema -->
            <div x-data="{ open: false }" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 relative">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('theme'); ?></h3>
                        <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5" x-text="themeLabel"></p>
                    </div>
                    <button @click="open = !open" class="relative">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
                <div x-show="open" @click.outside="open = false" x-transition
                     class="absolute left-4 right-4 top-full mt-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-600 z-20 overflow-hidden">
                    <button @click="setTheme('light'); open = false" class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                            :class="themeMode === 'light' ? 'bg-emerald-50 dark:bg-emerald-900/20' : ''">
                        <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span class="text-sm font-medium text-gray-800 dark:text-white"><?php echo __('light'); ?></span>
                        <svg x-show="themeMode === 'light'" class="w-4 h-4 text-emerald-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                    <button @click="setTheme('dark'); open = false" class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                            :class="themeMode === 'dark' ? 'bg-emerald-50 dark:bg-emerald-900/20' : ''">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <span class="text-sm font-medium text-gray-800 dark:text-white"><?php echo __('dark'); ?></span>
                        <svg x-show="themeMode === 'dark'" class="w-4 h-4 text-emerald-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                    <button @click="setTheme('system'); open = false" class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                            :class="themeMode === 'system' ? 'bg-emerald-50 dark:bg-emerald-900/20' : ''">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-sm font-medium text-gray-800 dark:text-white"><?php echo __('system'); ?></span>
                        <svg x-show="themeMode === 'system'" class="w-4 h-4 text-emerald-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- Dil -->
            <div x-data="{ open: false, savingLang: false }" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 relative">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('language'); ?></h3>
                        <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5" x-text="currentLangName"></p>
                    </div>
                    <button @click="open = !open" class="relative">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
                <div x-show="open" @click.outside="open = false" x-transition
                     class="absolute left-4 right-4 top-full mt-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-600 z-20 overflow-hidden">
                    <template x-for="lang in languages" :key="lang.code">
                        <button @click="changeLang(lang.code); open = false"
                                class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                                :class="currentLang === lang.code ? 'bg-emerald-50 dark:bg-emerald-900/20' : ''">
                            <span class="text-xl" x-text="lang.flag"></span>
                            <span class="text-sm font-medium text-gray-800 dark:text-white" x-text="lang.name"></span>
                            <svg x-show="currentLang === lang.code" class="w-4 h-4 text-emerald-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Yazı Boyutu -->
            <div x-data="{ open: false }" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 relative">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('font_size'); ?></h3>
                        <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5" x-text="fontSizeLabel"></p>
                    </div>
                    <button @click="open = !open" class="relative">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
                <div x-show="open" @click.outside="open = false" x-transition
                     class="absolute left-4 right-4 top-full mt-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-600 z-20 overflow-hidden p-4">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs text-gray-500 dark:text-gray-400">A</span>
                        <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400" x-text="fontSizeLabel"></span>
                        <span class="text-lg text-gray-500 dark:text-gray-400 font-bold">A</span>
                    </div>
                    <input
                        type="range"
                        min="12"
                        max="24"
                        step="2"
                        :value="fontSize"
                        @input="setFontSize(parseInt($event.target.value))"
                        class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-indigo-600"
                    />
                    <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <p class="text-gray-800 dark:text-white text-center" :style="'font-size:' + fontSize + 'px'">
                            Bismillahirrahmanirrahim
                        </p>
                    </div>
                </div>
            </div>

            <!-- Konum Ayarları -->
            <a href="/profil/konum"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('location_settings'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('city'); ?>, <?php echo __('district'); ?></p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Hesap Güvenliği -->
            <a href="/profil/guvenlik"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-yellow-100 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('account_security'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('current_password'); ?></p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Gizlilik -->
            <a href="/profil/gizlilik"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('privacy'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('privacy_settings'); ?></p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Geri Bildirim -->
            <a href="/profil/geri-bildirim"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-rose-100 dark:bg-rose-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('feedback'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('feedback_desc'); ?></p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Hakkında -->
            <a href="/profil/hakkinda"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo __('about'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('about_app'); ?></p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Çıkış Yap -->
            <button
                @click="showLogoutModal = true"
                class="w-full bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-red-100 dark:border-red-900/30 p-4 flex items-center gap-4 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors"
            >
                <div class="w-11 h-11 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0 text-left">
                    <h3 class="font-semibold text-red-600 dark:text-red-400 text-sm"><?php echo __('logout'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php echo __('logout_confirm'); ?></p>
                </div>
            </button>

        </div>

        <!-- App Version -->
        <div class="text-center mt-8 mb-4">
            <p class="text-gray-400 dark:text-gray-500 text-xs"><?php echo __('app_name'); ?> v1.0.0</p>
        </div>
    </div>

    <!-- Logout Modal -->
    <div
        x-show="showLogoutModal"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-black/50" @click="showLogoutModal = false"></div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-sm p-6 relative z-10">
            <div class="text-center">
                <div class="w-14 h-14 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2"><?php echo __('logout'); ?></h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-6"><?php echo __('logout_confirm'); ?></p>
                <div class="flex gap-3">
                    <button
                        @click="showLogoutModal = false"
                        class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-semibold text-sm hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                    >
                        <?php echo __('cancel'); ?>
                    </button>
                    <a
                        href="/cikis"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-semibold text-sm transition-colors text-center"
                    >
                        <?php echo __('logout'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
        function profileApp() {
            return {
                languages: [
                    { code: 'tr', name: 'Türkçe', flag: '🇹🇷' },
                    { code: 'en', name: 'English', flag: '🇬🇧' },
                    { code: 'ar', name: 'العربية', flag: '🇸🇦' }
                ],
                currentLang: <?php echo json_encode($settings['language'] ?? 'tr'); ?>,
                themeMode: localStorage.getItem('theme_mode') || 'system',
                get currentLangName() {
                    var lang = this.languages.find(l => l.code === this.currentLang);
                    return lang ? lang.name : 'Türkçe';
                },
                changeLang(code) {
                    this.currentLang = code;
                    fetch('/api/v1/profile', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ language: code })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        }
                    })
                    .catch(() => {
                        alert('Error');
                    });
                },
                get isDark() {
                    return document.documentElement.classList.contains('dark');
                },
                get themeLabel() {
                    var mode = this.themeMode;
                    if (mode === 'dark') return <?php echo json_encode(__('dark')); ?>;
                    if (mode === 'light') return <?php echo json_encode(__('light')); ?>;
                    return <?php echo json_encode(__('system')); ?>;
                },
                setTheme(mode) {
                    this.themeMode = mode;
                    localStorage.setItem('theme_mode', mode);
                    var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    var isDark = mode === 'dark' || (mode === 'system' && prefersDark);
                    document.documentElement.classList.toggle('dark', isDark);
                    fetch('/api/v1/theme', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ theme: mode })
                    });
                },
                showLogoutModal: false,
                fontSize: parseInt(localStorage.getItem('font_size')) || <?php echo (int)($settings['font_size'] ?? 16); ?>,
                get fontSizeLabel() {
                    var s = this.fontSize;
                    if (s <= 14) return <?php echo json_encode(__('small')); ?>;
                    if (s <= 18) return <?php echo json_encode(__('medium')); ?>;
                    if (s <= 22) return <?php echo json_encode(__('large')); ?>;
                    return <?php echo json_encode(__('extra_large')); ?>;
                },
                setFontSize(size) {
                    this.fontSize = size;
                    localStorage.setItem('font_size', size);
                    document.documentElement.style.fontSize = size + 'px';
                    fetch('/api/v1/settings', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ font_size: size })
                    });
                },
            };
        }
    </script>
