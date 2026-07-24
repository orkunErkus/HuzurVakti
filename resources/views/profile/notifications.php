<?php $hideNav = true; ?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-32" x-data="{ saving: false }">

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="/profil" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('notifications'); ?></h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">
        <form method="POST" action="/profil/bildirimler" @submit="saving = true">

            <!-- Namaz Vakitleri -->
            <section class="mb-8">
                <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3"><?php echo __('prayer_notification'); ?></h2>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">

                    <!-- İmsak -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm"><?php echo __('fajr'); ?></span>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_fajr" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_fajr'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Öğle -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm"><?php echo __('dhuhr'); ?></span>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_dhuhr" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_dhuhr'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- İkindi -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm"><?php echo __('asr'); ?></span>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_asr" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_asr'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Akşam -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm"><?php echo __('maghrib'); ?></span>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_maghrib" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_maghrib'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Yatsı -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm"><?php echo __('isha'); ?></span>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_isha" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_isha'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                </div>
            </section>

            <!-- 1 Saat Kala Geri Sayım -->
            <section class="mb-8">
                <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3"><?php echo __('countdown_settings'); ?></h2>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-rose-100 dark:bg-rose-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('countdown_before_prayer'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('countdown_before_prayer_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_countdown" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_countdown'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                </div>
            </section>

            <!-- Hatırlatma Süresi -->
            <section class="mb-8">
                <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3"><?php echo __('reminder_settings'); ?></h2>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('reminder_before'); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('reminder_before_desc'); ?></span>
                        </div>
                    </div>
                    <select name="reminder_minutes"
                            class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500">
                        <option value="5"  <?php echo (($settings['reminder_minutes'] ?? 10) == 5) ? 'selected' : ''; ?>>5 <?php echo __('minutes'); ?></option>
                        <option value="10" <?php echo (($settings['reminder_minutes'] ?? 10) == 10) ? 'selected' : ''; ?>>10 <?php echo __('minutes'); ?></option>
                        <option value="15" <?php echo (($settings['reminder_minutes'] ?? 10) == 15) ? 'selected' : ''; ?>>15 <?php echo __('minutes'); ?></option>
                        <option value="30" <?php echo (($settings['reminder_minutes'] ?? 10) == 30) ? 'selected' : ''; ?>>30 <?php echo __('minutes'); ?></option>
                        <option value="0"  <?php echo (($settings['reminder_minutes'] ?? 10) == 0) ? 'selected' : ''; ?>><?php echo __('exact_time'); ?></option>
                    </select>
                </div>
            </section>

            <!-- Diğer Bildirimler -->
            <section class="mb-8">
                <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3"><?php echo __('other_notifications'); ?></h2>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">

                    <!-- Hatim Hatırlatıcı -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('khatim_reminder'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('khatim_reminder_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_khatim" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_khatim'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Günlük Ayet -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('daily_verse'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('daily_verse_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_daily_verse" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_daily_verse'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Günün Hadisi -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('daily_hadith_notification'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('daily_hadith_notification_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_daily_hadith" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_daily_hadith'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Cuma Namazı -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('friday_prayer'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('friday_prayer_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_friday" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_friday'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Cuma Namazında Sessize Al -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.5 15.5L8 13l4 4 6-8 3.5 3.5M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('friday_mute'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('friday_mute_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="friday_mute_enabled" value="1" class="sr-only peer"
                                <?php echo ($settings['friday_mute_enabled'] ?? 0) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Kandil Geceleri -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('kandil_notification'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('kandil_notification_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_kandil" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_kandil'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <!-- Ramazan -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('ramadan_notification'); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('ramadan_notification_desc'); ?></span>
                            </div>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="notification_ramadan" value="1" class="sr-only peer"
                                <?php echo ($settings['notification_ramadan'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                </div>
            </section>

            <!-- Ses ve Titreşim Ayarları -->
            <section class="mb-8">
                <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3"><?php echo __('sound_vibration'); ?></h2>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">

                    <!-- Ezan Sesi -->
                    <div class="p-4">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3"><?php echo __('adhan_sound'); ?></label>
                        <div class="space-y-2">
                            <?php
                            $sounds = [
                                'classic' => __('classic_adhan'),
                                'marmara' => __('marmara_sounds'),
                                'mekke' => __('mecca_adhan'),
                                'medine' => __('medina_adhan'),
                                'standard' => __('standard'),
                            ];
                            $currentSound = $settings['adhan_sound'] ?? 'marmara';
                            ?>
                            <select name="adhan_sound"
                                    class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500">
                                <?php foreach ($sounds as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo $currentSound === $value ? 'selected' : ''; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Titreşim -->
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm"><?php echo __('vibration'); ?></span>
                        </div>
                        <label class="relative inline-flex cursor-pointer">
                            <input type="checkbox" name="vibration" value="1" class="sr-only peer"
                                <?php echo ($settings['vibration'] ?? 1) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                </div>
            </section>

            <!-- Save Button -->
            <div class="mt-8">
                <button type="submit" :disabled="saving"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-400 text-white py-3 rounded-xl font-bold text-sm transition-colors flex items-center justify-center gap-2">
                    <svg x-show="saving" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="saving ? '<?php echo __('loading'); ?>' : '<?php echo __('save'); ?>'"></span>
                </button>
            </div>

        </form>
    </div>
</div>
