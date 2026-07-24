<?php $bottomNavActive = 'prayer'; ?>
<div x-data="prayerTimes()" x-init="init()">

    <style>
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-scale-in { animation: scaleIn 0.2s ease-out; }
        .animate-fade-in { animation: fadeIn 0.2s ease-out; }
    </style>

    <!-- Header -->
    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <?php echo __('prayer_times'); ?>
                </h1>
                <div class="text-right">
                    <div class="text-lg font-bold font-mono" x-text="liveTime">--:--:--</div>
                    <div class="text-emerald-200 text-xs" x-text="todayDate"></div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Today's Prayer Times -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-4 py-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-white font-semibold"><?php echo __('todays_prayer_times'); ?></h2>
                    <span class="text-emerald-100 text-sm" x-text="todayDate"></span>
                </div>
            </div>

            <!-- Next Prayer Banner -->
            <div x-show="nextPrayer" class="bg-gold-50 dark:bg-yellow-900/20 border-l-4 border-gold-500 p-3 mx-4 mt-4 rounded-r-xl">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gold-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="text-sm font-medium text-gold-800 dark:text-yellow-200"><?php echo __('next_time'); ?>: <strong x-text="nextPrayer?.name"></strong> - <span x-text="nextPrayer?.time"></span></span>
                </div>
            </div>

            <div class="p-4 space-y-3">
                <template x-for="(prayer, index) in todayTimes" :key="prayer.name">
                    <div class="flex items-center justify-between p-3 rounded-xl transition-all duration-300"
                        :class="{
                            'bg-emerald-50 dark:bg-emerald-900/20 border-2 border-emerald-400 shadow-md': prayer.status === 'current',
                            'bg-gold-50 dark:bg-yellow-900/20 border border-gold-200 dark:border-yellow-700': prayer.status === 'next',
                            'bg-gray-50 dark:bg-gray-700 opacity-70': prayer.status === 'past',
                            'bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700': prayer.status === 'future'
                        }">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center"
                                :class="{
                                    'bg-emerald-500 text-white': prayer.status === 'current',
                                    'bg-gold-400 text-white': prayer.status === 'next',
                                    'bg-gray-200 dark:bg-gray-600 text-gray-500 dark:text-gray-400': prayer.status === 'past',
                                    'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400': prayer.status === 'future'
                                }">
                                <span x-html="prayer.icon"></span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-800 dark:text-gray-100" x-text="prayer.name"></span>
                                <span x-show="prayer.status === 'current'"
                                    class="ml-2 text-xs bg-emerald-500 text-white px-2 py-0.5 rounded-full"><?php echo __('now'); ?></span>
                                <span x-show="prayer.status === 'next'"
                                    class="ml-2 text-xs bg-gold-400 text-white px-2 py-0.5 rounded-full"><?php echo __('next'); ?></span>
                            </div>
                        </div>
                        <span class="text-lg font-bold"
                            :class="{
                                'text-emerald-600 dark:text-emerald-400': prayer.status === 'current',
                                'text-gold-600 dark:text-yellow-400': prayer.status === 'next',
                                'text-gray-400 dark:text-gray-500': prayer.status === 'past',
                                'text-gray-700 dark:text-gray-200': prayer.status === 'future'
                            }"
                            x-text="prayer.time"></span>
                    </div>
                </template>
            </div>
        </div>

        <!-- Kerahat Vakitleri -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-amber-600 to-amber-700 px-4 py-3">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <h2 class="text-white font-semibold"><?php echo __('kerahat_times'); ?></h2>
                </div>
            </div>

            <div class="p-4 space-y-3" x-show="todayKerahat.length > 0">
                <template x-for="(k, index) in todayKerahat" :key="index">
                    <div class="flex items-center justify-between p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-xl">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-semibold text-amber-800 dark:text-amber-200" x-text="k.name"></span>
                                <p class="text-amber-700 dark:text-amber-300 text-xs mt-0.5" x-text="k.desc"></p>
                            </div>
                        </div>
                        <span class="text-lg font-bold text-amber-600 dark:text-amber-400 font-mono" x-text="k.time"></span>
                    </div>
                </template>
            </div>
            <div class="px-4 py-3 text-center text-amber-700 dark:text-amber-300 text-sm" x-show="todayKerahat.length === 0">
                <?php echo __('no_kerahat_today'); ?>
            </div>
        </div>

        <!-- Namaz Duaları -->
        <div x-show="selectedCity" class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-4 py-3 flex items-center justify-between cursor-pointer" @click="showDuas = !showDuas">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <h2 class="text-white font-semibold"><?php echo __('prayer_supplications'); ?></h2>
                </div>
                <svg class="w-5 h-5 text-white transition-transform" :class="showDuas ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            <div x-show="showDuas" x-transition>
                <!-- Günün Duası -->
                <div x-show="dailyDua" class="p-4 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-xs font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider"><?php echo __('dua_of_the_day'); ?></span>
                        <span class="text-[10px] bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 px-2 py-0.5 rounded-full font-medium"><?php echo __('daily'); ?></span>
                    </div>
                    <div class="bg-teal-50 dark:bg-teal-900/20 rounded-xl p-4">
                        <p class="text-lg text-right font-arabic leading-loose text-gray-800 dark:text-gray-100 mb-3" dir="rtl" x-text="dailyDua?.arabic"></p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 italic mb-2" x-text="dailyDua?.pronunciation"></p>
                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-2" x-text="dailyDua?.translation"></p>
                        <p class="text-xs text-gray-500 dark:text-gray-500" x-text="'<?php echo __('source'); ?>: ' + (dailyDua?.source || '')"></p>
                    </div>
                </div>

                <!-- Tüm Namaz Duaları -->
                <div class="p-4">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3"><?php echo __('all_prayer_supplications'); ?></h3>
                    <div class="space-y-3" x-show="prayerDuas.length > 0">
                        <template x-for="dua in prayerDuas" :key="dua.id">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
                                <h4 class="font-semibold text-gray-800 dark:text-gray-100 text-sm mb-2" x-text="dua.title"></h4>
                                <p class="text-base text-right font-arabic leading-loose text-gray-800 dark:text-gray-100 mb-2" dir="rtl" x-text="dua.arabic"></p>
                                <p class="text-xs text-gray-600 dark:text-gray-400 italic mb-1" x-text="dua.pronunciation"></p>
                                <p class="text-xs text-gray-700 dark:text-gray-300 mb-1" x-text="dua.translation"></p>
                                <p class="text-[10px] text-gray-500 dark:text-gray-500" x-text="'<?php echo __('source'); ?>: ' + dua.source"></p>
                            </div>
                        </template>
                    </div>
                    <div x-show="prayerDuas.length === 0 && !duasLoading" class="text-center text-sm text-gray-500 dark:text-gray-400 py-4">
                        <?php echo __('no_supplications_found'); ?>
                    </div>
                    <div x-show="duasLoading" class="text-center py-4">
                        <div class="animate-spin inline-block w-5 h-5 border-2 border-teal-600 border-t-transparent rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Esmaül Hüsna -->
        <div x-show="selectedCity" class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-4 py-3 flex items-center justify-between cursor-pointer" @click="showEsma = !showEsma">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    <h2 class="text-white font-semibold">Esmaül Hüsna</h2>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-indigo-200" x-text="'99'"></span>
                    <svg class="w-5 h-5 text-white transition-transform" :class="showEsma ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            <div x-show="showEsma" x-transition>
                <div class="p-4">
                    <div class="relative mb-4">
                        <input type="text" x-model="esmaSearch" placeholder="<?php echo __('esma_search_placeholder'); ?>"
                            class="w-full px-4 py-2.5 pl-10 bg-gray-100 dark:bg-gray-700 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none text-gray-800 dark:text-white">
                        <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    <div x-show="esmaLoading" class="text-center py-8">
                        <div class="animate-spin inline-block w-6 h-6 border-2 border-indigo-600 border-t-transparent rounded-full"></div>
                    </div>

                    <div x-show="!esmaLoading && esmaNames.length > 0" class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <template x-for="name in filteredEsma" :key="name.id">
                            <a :href="'/esma/' + name.number"
                                class="bg-gray-50 dark:bg-gray-700 rounded-xl p-3 text-center hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition border border-gray-100 dark:border-gray-600 hover:border-indigo-200 dark:hover:border-indigo-700 group">
                                <div class="text-base font-bold text-indigo-700 dark:text-indigo-300 group-hover:text-indigo-600 mb-1 font-arabic leading-relaxed" x-text="name.arabic"></div>
                                <div class="text-[10px] font-medium text-gray-600 dark:text-gray-400 mb-0.5" x-text="name.pronunciation"></div>
                                <div class="text-[9px] text-gray-500 dark:text-gray-500 leading-tight line-clamp-2" x-text="name.turkish_meaning"></div>
                            </a>
                        </template>
                    </div>
                    <div x-show="!esmaLoading && filteredEsma.length === 0" class="text-center text-sm text-gray-500 dark:text-gray-400 py-4">
                        <?php echo __('no_results_found'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- View Toggle -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-4">
            <div class="flex gap-2 mb-4">
                <button @click="viewMode = viewMode === 'weekly' ? null : 'weekly'"
                    class="flex-1 py-2 px-4 rounded-xl font-medium transition"
                    :class="viewMode === 'weekly' ? 'bg-emerald-600 text-white shadow-lg' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'">
                    <?php echo __('weekly'); ?>
                </button>
                <button @click="viewMode = viewMode === 'monthly' ? null : 'monthly'"
                    class="flex-1 py-2 px-4 rounded-xl font-medium transition"
                    :class="viewMode === 'monthly' ? 'bg-emerald-600 text-white shadow-lg' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'">
                    <?php echo __('monthly_calendar'); ?>
                </button>
            </div>

            <!-- Weekly View - Clean Card Layout -->
            <div x-show="viewMode === 'weekly'" x-transition>
                <div class="space-y-3">
                    <template x-for="(day, index) in weeklyTimes" :key="index">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden"
                            :class="day.isToday ? 'ring-2 ring-emerald-400 shadow-lg' : ''">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-4 gap-3"
                                :class="day.isToday ? 'bg-emerald-50 dark:bg-emerald-900/20' : ''">
                                <div class="flex items-center gap-3 flex-1 min-w-0">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
                                        :class="day.isToday ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300'">
                                        <span class="text-lg font-bold" x-text="day.dayName"></span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-gray-800 dark:text-gray-100 truncate" x-text="day.dayName + ' ' + day.date"></span>
                                            <span x-show="day.isToday" class="text-xs bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 px-2 py-0.5 rounded-full font-medium"><?php echo __('today'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Prayer times - always visible -->
                            <div class="px-4 pb-4 border-t border-gray-50 dark:border-gray-700" :class="day.isToday ? 'bg-emerald-50 dark:bg-emerald-900/20' : ''">
                                <div class="grid grid-cols-3 gap-2 sm:gap-3 pt-3">
                                    <div class="text-center p-2 rounded-lg" :class="day.imsak && day.imsak !== '--:--' ? 'bg-emerald-50 dark:bg-emerald-900/20' : 'bg-gray-50 dark:bg-gray-700'">
                                        <div class="text-[10px] text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide"><?php echo __('imsak'); ?></div>
                                        <div class="text-sm font-bold text-gray-700 dark:text-gray-200" x-text="day.imsak || '--:--'"></div>
                                    </div>
                                    <div class="text-center p-2 rounded-lg" :class="day.gunes && day.gunes !== '--:--' ? 'bg-amber-50 dark:bg-amber-900/20' : 'bg-gray-50 dark:bg-gray-700'">
                                        <div class="text-[10px] text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide"><?php echo __('gunes'); ?></div>
                                        <div class="text-sm font-bold text-gray-700 dark:text-gray-200" x-text="day.gunes || '--:--'"></div>
                                    </div>
                                    <div class="text-center p-2 rounded-lg" :class="day.ogle && day.ogle !== '--:--' ? 'bg-emerald-50 dark:bg-emerald-900/20' : 'bg-gray-50 dark:bg-gray-700'">
                                        <div class="text-[10px] text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide"><?php echo __('ogle'); ?></div>
                                        <div class="text-sm font-bold text-gray-700 dark:text-gray-200" x-text="day.ogle || '--:--'"></div>
                                    </div>
                                    <div class="text-center p-2 rounded-lg" :class="day.ikindi && day.ikindi !== '--:--' ? 'bg-orange-50 dark:bg-orange-900/20' : 'bg-gray-50 dark:bg-gray-700'">
                                        <div class="text-[10px] text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide"><?php echo __('ikindi'); ?></div>
                                        <div class="text-sm font-bold text-gray-700 dark:text-gray-200" x-text="day.ikindi || '--:--'"></div>
                                    </div>
                                    <div class="text-center p-2 rounded-lg" :class="day.aksam && day.aksam !== '--:--' ? 'bg-red-50 dark:bg-red-900/20' : 'bg-gray-50 dark:bg-gray-700'">
                                        <div class="text-[10px] text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide"><?php echo __('aksam'); ?></div>
                                        <div class="text-sm font-bold text-gray-700 dark:text-gray-200" x-text="day.aksam || '--:--'"></div>
                                    </div>
                                    <div class="text-center p-2 rounded-lg" :class="day.yatsi && day.yatsi !== '--:--' ? 'bg-indigo-50 dark:bg-indigo-900/20' : 'bg-gray-50 dark:bg-gray-700'">
                                        <div class="text-[10px] text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide"><?php echo __('yatsi'); ?></div>
                                        <div class="text-sm font-bold text-gray-700 dark:text-gray-200" x-text="day.yatsi || '--:--'"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Monthly Calendar View - Clean & Functional -->
            <div x-show="viewMode === 'monthly'" x-transition>
                <div class="flex items-center justify-between mb-4">
                    <button @click="prevMonth()" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <span class="font-semibold text-gray-800 dark:text-gray-100" x-text="monthName + ' ' + year"></span>
                    <button @click="nextMonth()" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Day headers -->
                <div class="grid grid-cols-7 gap-1 mb-2">
                    <template x-for="day in <?php echo htmlspecialchars(json_encode([__('day_pzt'), __('day_sal'), __('day_car'), __('day_per'), __('day_cum'), __('day_cmt'), __('day_paz')]), ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="text-center text-xs font-medium text-gray-500 dark:text-gray-400 py-2" x-text="day"></div>
                    </template>
                </div>
                
                <!-- Calendar grid -->
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="(day, index) in calendarDays" :key="index">
                        <div class="aspect-square rounded-lg flex flex-col items-center justify-center relative cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition"
                            :class="{
                                'bg-emerald-100 dark:bg-emerald-900/30 ring-2 ring-emerald-400': day.isToday,
                                'text-gray-400 dark:text-gray-500': !day.currentMonth,
                                'text-gray-700 dark:text-gray-200 font-medium': day.currentMonth && !day.isToday
                            }"
                            @click="day.currentMonth && showDayPrayers(day)">
                            <span class="text-sm" x-text="day.date"></span>
                            <!-- Prayer indicator dots -->
                            <div class="flex gap-0.5 mt-1" x-show="day.currentMonth && dayHasPrayers(day)">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-400"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                            </div>
                        </div>
                    </template>
                </div>
                
                <!-- Selected day prayer detail -->
                <div x-show="selectedMonthDay" class="mt-4 p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl border border-emerald-100 dark:border-emerald-700 animate-fade-in">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-semibold text-emerald-800 dark:text-emerald-200" x-text="selectedMonthDay ? selectedMonthDay.dayName + ' ' + selectedMonthDay.date + ' ' + monthName + ' ' + year : ''"></h4>
                        <button @click="selectedMonthDay = null" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="prayer in selectedMonthDayPrayers" :key="prayer.name">
                            <div class="text-center p-3 rounded-lg" :class="prayer.bgClass">
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wide" x-text="prayer.name"></div>
                                <div class="text-lg font-bold text-gray-800 dark:text-gray-100" x-text="prayer.time"></div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add to Calendar -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-4">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <?php echo __('add_to_calendar'); ?>
            </h3>
            <div class="flex gap-2">
                <button @click="addToCalendar('google')"
                    class="flex-1 py-2.5 px-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl text-sm font-medium transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Google
                </button>
                <button @click="addToCalendar('apple')"
                    class="flex-1 py-2.5 px-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl text-sm font-medium transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                    </svg>
                    Apple
                </button>
                <button @click="addToCalendar('ics')"
                    class="flex-1 py-2.5 px-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl text-sm font-medium transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <?php echo __('download'); ?>
                </button>
            </div>
        </div>

        <!-- Notification Settings -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-4">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <?php echo __('notification_settings'); ?>
            </h3>
            <div class="space-y-3">
                <template x-for="prayer in notificationPrayers" :key="prayer.name">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="font-medium text-gray-700 dark:text-gray-200" x-text="prayer.name"></span>
                            <span class="text-sm text-gray-500 dark:text-gray-400" x-text="prayer.time"></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <select x-model="prayer.minutesBefore" class="text-sm border border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2 py-1">
                                <option value="0"><?php echo __('simultaneous'); ?></option>
                                <option value="5">5 <?php echo __('minutes_before'); ?></option>
                                <option value="10">10 <?php echo __('minutes_before'); ?></option>
                                <option value="15">15 <?php echo __('minutes_before'); ?></option>
                                <option value="30">30 <?php echo __('minutes_before'); ?></option>
                            </select>
                            <button @click="prayer.enabled = !prayer.enabled"
                                class="w-12 h-6 rounded-full transition-colors duration-300"
                                :class="prayer.enabled ? 'bg-emerald-500' : 'bg-gray-300 dark:bg-gray-600'">
                                <div class="w-5 h-5 bg-white rounded-full shadow-md transform transition-transform duration-300"
                                    :class="prayer.enabled ? 'translate-x-6' : 'translate-x-0.5'"></div>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </main>

    <!-- Selected Month Day Modal -->
    <div x-show="selectedMonthDay" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click="selectedMonthDay = null" class="absolute inset-0"></div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 relative z-10 shadow-xl animate-scale-in">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-bold text-gray-800 dark:text-white" x-text="selectedMonthDay ? selectedMonthDay.dayName + ' ' + selectedMonthDay.date + ' ' + monthName + ' ' + year : ''"></h4>
                <button @click="selectedMonthDay = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <template x-for="prayer in selectedMonthDayPrayers" :key="prayer.name">
                    <div class="text-center p-3 rounded-lg" :class="prayer.bgClass">
                        <div class="text-[10px] text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wide" x-text="prayer.name"></div>
                        <div class="text-lg font-bold text-gray-800 dark:text-white" x-text="prayer.time"></div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        const PRAYER_ICONS = {
            imsak: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>',
            gunes: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
            ogle: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
            ikindi: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
            aksam: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>',
            yatsi: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>',
            kerahat_sunrise: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
            kerahat_noon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
            kerahat_sunset: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>'
        };

        function prayerTimes() {
            return {
                selectedCity: null,
                viewMode: null,
                liveTime: new Date().toLocaleTimeString('tr-TR'),
                todayDate: new Date().toLocaleDateString('tr-TR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }),
                todayTimes: [],
                todayKerahat: [],
                nextPrayer: null,
                weeklyTimes: [],
                monthName: '',
                year: new Date().getFullYear(),
                currentMonth: new Date().getMonth(),
                calendarDays: [],
                selectedMonthDay: null,
                selectedMonthDayPrayers: [],
                notificationPrayers: [],
                allPrayerData: [],
                loading: false,
                countdownMinutes: '--',
                countdownProgress: 0,
                countdownInterval: null,
                dailyDua: null,
                prayerDuas: [],
                showDuas: false,
                duasLoading: false,
                showEsma: false,
                esmaNames: [],
                esmaSearch: '',
                esmaLoading: false,

                async init() {
                    this.updateClock();
                    setInterval(() => this.updateClock(), 1000);

                    const saved = localStorage.getItem('huzur_location');
                    if (saved) {
                        try {
                            const loc = JSON.parse(saved);
                            if (loc.id) {
                                this.selectedCity = { id: loc.id, city: loc.name, region: loc.district };
                                this.fetchPrayerTimes();
                            }
                        } catch (e) {}
                    }
                    this.fetchPrayerDuas();
                    this.fetchEsma();
                },

                get filteredEsma() {
                    if (!this.esmaSearch) return this.esmaNames;
                    const q = this.esmaSearch.toLowerCase();
                    return this.esmaNames.filter(n =>
                        n.arabic.includes(q) ||
                        n.pronunciation.toLowerCase().includes(q) ||
                        n.turkish_meaning.toLowerCase().includes(q)
                    );
                },

                updateClock() {
                    const now = new Date();
                    this.liveTime = now.toLocaleTimeString('tr-TR');
                    this.todayDate = now.toLocaleDateString('tr-TR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                },

                fetchPrayerTimes() {
                    if (!this.selectedCity) return;
                    this.loading = true;

                    fetch('/api/v1/diyanet/prayertimes?location_id=' + this.selectedCity.id)
                        .then(r => r.json())
                        .then(data => {
                            this.allPrayerData = data.data || [];
                            this.processTodayTimes();
                            this.calculateWeeklyTimes();
                            this.generateCalendar();
                            this.loading = false;
                        })
                        .catch(() => {
                            this.loading = false;
                            alert('<?php echo __('could_not_fetch_prayer_times'); ?>');
                        });
                },

                async fetchPrayerDuas() {
                    this.duasLoading = true;
                    try {
                        const [dailyRes, allDuasRes] = await Promise.all([
                            fetch('/api/v1/dua/random'),
                            fetch('/api/v1/duas?per_page=100')
                        ]);
                        const dailyData = await dailyRes.json();
                        if (dailyData.success && dailyData.data?.dua) {
                            this.dailyDua = dailyData.data.dua;
                        }
                        const allData = await allDuasRes.json();
                        if (allData.success && allData.data?.data) {
                            this.prayerDuas = allData.data.data;
                        }
                    } catch (e) {}
                    this.duasLoading = false;
                },

                async fetchEsma() {
                    this.esmaLoading = true;
                    try {
                        const res = await fetch('/api/v1/esma');
                        const json = await res.json();
                        if (json.success && json.data?.data) {
                            this.esmaNames = json.data.data;
                        }
                    } catch (e) {}
                    this.esmaLoading = false;
                },

                processTodayTimes() {
                    const today = new Date().toISOString().split('T')[0];
                    const todayData = this.allPrayerData.find(d => d.date.startsWith(today));

                    if (!todayData) {
                        this.todayTimes = [];
                        return;
                    }

                    const prayerMap = [
                        { key: 'fajr', name: '<?php echo __('imsak'); ?>', icon: 'imsak' },
                        { key: 'sun', name: '<?php echo __('gunes'); ?>', icon: 'gunes' },
                        { key: 'dhuhr', name: '<?php echo __('ogle'); ?>', icon: 'ogle' },
                        { key: 'asr', name: '<?php echo __('ikindi'); ?>', icon: 'ikindi' },
                        { key: 'maghrib', name: '<?php echo __('aksam'); ?>', icon: 'aksam' },
                        { key: 'isha', name: '<?php echo __('yatsi'); ?>', icon: 'yatsi' }
                    ];

                    const now = new Date();
                    const currentMinutes = now.getHours() * 60 + now.getMinutes();

                    this.todayTimes = prayerMap.map(p => {
                        const time = todayData[p.key];
                        const [h, m] = time.split(':').map(Number);
                        const prayerMinutes = h * 60 + m;
                        let status = 'future';
                        if (prayerMinutes < currentMinutes) status = 'past';
                        else if (prayerMinutes === currentMinutes) status = 'current';
                        return { name: p.name, time, status, icon: PRAYER_ICONS[p.icon] };
                    });

                    // Kerahat vakitlerini hesapla
                    this.todayKerahat = this.calculateKerahat(todayData);

                    const futurePrayers = this.todayTimes.filter(p => p.status !== 'past');
                    this.nextPrayer = futurePrayers.length > 0 ? futurePrayers[0] : null;

                    // Initialize notification prayers
                    this.notificationPrayers = this.todayTimes.map(p => ({
                        name: p.name,
                        time: p.time,
                        minutesBefore: 10,
                        enabled: true
                    }));
                },

                calculateKerahat(data) {
                    const kerahat = [];

                    // 1. Güneş doğuşu (İşrak) - Güneş + 15-20 dk
                    if (data.sun) {
                        const [h, m] = data.sun.split(':').map(Number);
                        const sunriseMin = h * 60 + m;
                        const ishrakMin = sunriseMin + 18; // ~18 dk sonra (işrak vakti)
                        const ishrakH = Math.floor(ishrakMin / 60) % 24;
                        const ishrakM = ishrakMin % 60;
                        kerahat.push({
                            name: '<?php echo __('kerahat_sunrise'); ?>',
                            time: `${String(ishrakH).padStart(2,'0')}:${String(ishrakM).padStart(2,'0')}`,
                            desc: '<?php echo __('kerahat_sunrise_desc'); ?>'
                        });
                    }

                    // 2. Güneş tam tepeden geçişi (İstiva) - Öğle - 10-15 dk
                    if (data.dhuhr) {
                        const [h, m] = data.dhuhr.split(':').map(Number);
                        const dhuhrMin = h * 60 + m;
                        const istivaMin = dhuhrMin - 12; // ~12 dk önce
                        const istivaH = Math.floor(istivaMin / 60) % 24;
                        const istivaM = istivaMin % 60;
                        kerahat.push({
                            name: '<?php echo __('kerahat_noon'); ?>',
                            time: `${String(istivaH).padStart(2,'0')}:${String(istivaM).padStart(2,'0')}`,
                            desc: '<?php echo __('kerahat_noon_desc'); ?>'
                        });
                    }

                    // 3. Güneş batışı (Akşam kerahat) - Akşam - 15-20 dk
                    if (data.maghrib) {
                        const [h, m] = data.maghrib.split(':').map(Number);
                        const maghribMin = h * 60 + m;
                        const kerahatMin = maghribMin - 18; // ~18 dk önce
                        const kerahatH = Math.floor(kerahatMin / 60) % 24;
                        const kerahatM = kerahatMin % 60;
                        kerahat.push({
                            name: '<?php echo __('kerahat_sunset'); ?>',
                            time: `${String(kerahatH).padStart(2,'0')}:${String(kerahatM).padStart(2,'0')}`,
                            desc: '<?php echo __('kerahat_sunset_desc'); ?>'
                        });
                    }

                    return kerahat;
                },

                calculateWeeklyTimes() {
                    const dayNames = <?php echo json_encode([__('day_paz'), __('day_pzt'), __('day_sal'), __('day_car'), __('day_per'), __('day_cum'), __('day_cmt')]); ?>;
                    const prayerKeys = ['fajr', 'sun', 'dhuhr', 'asr', 'maghrib', 'isha'];
                    const prayerTR = ['imsak', 'gunes', 'ogle', 'ikindi', 'aksam', 'yatsi'];
                    const today = new Date();

                    this.weeklyTimes = [];
                    for (let i = 0; i < 7; i++) {
                        const date = new Date(today);
                        date.setDate(today.getDate() + i);
                        const dateStr = date.toISOString().split('T')[0];
                        const dayData = this.allPrayerData.find(d => d.date.startsWith(dateStr));

                        const dayTimes = {};
                        if (dayData) {
                            prayerKeys.forEach((key, j) => { dayTimes[prayerTR[j]] = dayData[key]; });
                        }

                        this.weeklyTimes.push({
                            dayName: dayNames[date.getDay()],
                            date: date.getDate() + '/' + (date.getMonth() + 1),
                            isToday: i === 0,
                            imsak: dayTimes.imsak || '--:--',
                            gunes: dayTimes.gunes || '--:--',
                            ogle: dayTimes.ogle || '--:--',
                            ikindi: dayTimes.ikindi || '--:--',
                            aksam: dayTimes.aksam || '--:--',
                            yatsi: dayTimes.yatsi || '--:--'
                        });
                    }
                },

                generateCalendar() {
                    const months = <?php echo json_encode([__('month_january'), __('month_february'), __('month_march'), __('month_april'), __('month_may'), __('month_june'), __('month_july'), __('month_august'), __('month_september'), __('month_october'), __('month_november'), __('month_december')]); ?>;
                    this.monthName = months[this.currentMonth];

                    const firstDay = new Date(this.year, this.currentMonth, 1).getDay();
                    const daysInMonth = new Date(this.year, this.currentMonth + 1, 0).getDate();
                    const today = new Date();

                    this.calendarDays = [];
                    const startDay = firstDay === 0 ? 6 : firstDay - 1;
                    for (let i = 0; i < startDay; i++) {
                        this.calendarDays.push({ date: '', currentMonth: false, isToday: false });
                    }
                    for (let i = 1; i <= daysInMonth; i++) {
                        // Check if this day has prayer data
                        const dateStr = this.year + '-' + String(this.currentMonth + 1).padStart(2, '0') + '-' + String(i).padStart(2, '0');
                        const dayData = this.allPrayerData.find(d => d.date && d.date.startsWith(dateStr));
                        this.calendarDays.push({
                            date: i,
                            currentMonth: true,
                            isToday: today.getDate() === i && today.getMonth() === this.currentMonth && today.getFullYear() === this.year,
                            hasPrayers: !!dayData
                        });
                    }
                },

                prevMonth() {
                    if (this.currentMonth === 0) { this.currentMonth = 11; this.year--; }
                    else this.currentMonth--;
                    this.generateCalendar();
                },

                nextMonth() {
                    if (this.currentMonth === 11) { this.currentMonth = 0; this.year++; }
                    else this.currentMonth++;
                    this.generateCalendar();
                },

                dayHasPrayers(day) {
                    return day.currentMonth && day.hasPrayers;
                },

                showDayPrayers(day) {
                    if (!day.currentMonth || !day.hasPrayers) return;
                    const dateStr = this.year + '-' + String(this.currentMonth + 1).padStart(2, '0') + '-' + String(day.date).padStart(2, '0');
                    const dayData = this.allPrayerData.find(d => d.date.startsWith(dateStr));
                    if (!dayData) return;

                    const dayNames = <?php echo json_encode([__('day_paz'), __('day_pzt'), __('day_sal'), __('day_car'), __('day_per'), __('day_cum'), __('day_cmt')]); ?>;
                    const dateObj = new Date(this.year, this.currentMonth, day.date);
                    
                    this.selectedMonthDay = {
                        dayName: dayNames[dateObj.getDay()],
                        date: day.date
                    };

                    this.selectedMonthDayPrayers = [
                        { name: '<?php echo __('imsak'); ?>', time: dayData.fajr || '--:--', bgClass: 'bg-emerald-50 dark:bg-emerald-900/20' },
                        { name: '<?php echo __('gunes'); ?>', time: dayData.sun || '--:--', bgClass: 'bg-amber-50 dark:bg-amber-900/20' },
                        { name: '<?php echo __('ogle'); ?>', time: dayData.dhuhr || '--:--', bgClass: 'bg-emerald-50 dark:bg-emerald-900/20' },
                        { name: '<?php echo __('ikindi'); ?>', time: dayData.asr || '--:--', bgClass: 'bg-orange-50 dark:bg-orange-900/20' },
                        { name: '<?php echo __('aksam'); ?>', time: dayData.maghrib || '--:--', bgClass: 'bg-red-50 dark:bg-red-900/20' },
                        { name: '<?php echo __('yatsi'); ?>', time: dayData.isha || '--:--', bgClass: 'bg-indigo-50 dark:bg-indigo-900/20' }
                    ];
                },

                addToCalendar(type) {
                    if (!this.todayTimes.length) return;
                    
                    const today = new Date();
                    const dateStr = today.toISOString().split('T')[0];
                    const events = this.todayTimes.filter(p => p.time && p.time !== '--:--');
                    
                    if (type === 'google') {
                        const urls = events.map(p => {
                            const [h, m] = p.time.split(':').map(Number);
                            const start = new Date(today.getFullYear(), today.getMonth(), today.getDate(), h, m);
                            const end = new Date(start.getTime() + 20 * 60000);
                            const fmt = (d) => d.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
                            return `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(p.name + ' Namazı')}&dates=${fmt(start)}/${fmt(end)}&details=${encodeURIComponent('<?php echo __('prayer_added_from_app'); ?>')}`;
                        });
                        urls.forEach(u => window.open(u, '_blank'));
                    } else if (type === 'apple') {
                        // Apple Calendar doesn't have direct web URL, show info
                        alert('<?php echo __('apple_calendar_info'); ?>');
                    } else if (type === 'ics') {
                        this.downloadICS(events, dateStr);
                    }
                },
                
                downloadICS(events, dateStr) {
                    const today = new Date();
                    const dtStamp = new Date().toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
                    
                    let ics = `BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Huzur Vakti//Namaz Vakitleri//TR
CALSCALE:GREGORIAN
METHOD:PUBLISH
`;
                    
                    events.forEach(p => {
                        const [h, m] = p.time.split(':').map(Number);
                        const start = new Date(today.getFullYear(), today.getMonth(), today.getDate(), h, m);
                        const end = new Date(start.getTime() + 20 * 60000);
                        
                        const fmt = (d) => d.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
                        
                        ics += `BEGIN:VEVENT
`;
                        ics += `UID:${p.name.toLowerCase()}-${dateStr}@huzurvakti
`;
                        ics += `DTSTAMP:${dtStamp}
`;
                        ics += `DTSTART:${fmt(start)}
`;
                        ics += `DTEND:${fmt(end)}
`;
                        ics += `SUMMARY:${p.name} <?php echo __('prayer'); ?>
`;
                        ics += `DESCRIPTION:Huzur Vakti uygulaması üzerinden eklendi
`;
                        ics += `END:VEVENT
`;
                    });
                    
                    ics += 'END:VCALENDAR';
                    
                    const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `namaz-vakitleri-${dateStr}.ics`;
                    a.click();
                    URL.revokeObjectURL(url);
                },
            };
        }
    </script>
</div>
