<?php $bottomNavActive = 'quran'; ?>
<div x-data="quranApp()" class="min-h-screen" :class="{'pattern-overlay': true}">

    <!-- Header with Islamic Pattern -->
    <header class="relative overflow-hidden bg-gradient-to-br from-emerald-800 via-emerald-700 to-emerald-900 text-white">
        <!-- Decorative Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 400 200" preserveAspectRatio="none">
                <defs>
                    <pattern id="islamic-pattern" x="0" y="0" width="60" height="60" patternUnits="userSpaceOnUse">
                        <path d="M30 0 L60 30 L30 60 L0 30 Z" fill="none" stroke="white" stroke-width="0.5"/>
                        <circle cx="30" cy="30" r="10" fill="none" stroke="white" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#islamic-pattern)"/>
            </svg>
        </div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/20 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-emerald-400/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl"></div>

        <div class="relative max-w-4xl mx-auto px-4 pt-6 pb-8">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-2xl font-bold flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span><?php echo __('quran_title'); ?></span>
                </h1>
                <div class="flex items-center gap-2 text-emerald-100/80 text-xs">
                    <span class="hidden sm:inline">114 <?php echo __('surahs'); ?></span>
                    <span class="w-1 h-1 rounded-full bg-emerald-400/50 hidden sm:inline"></span>
                    <span>604 <?php echo __('pages'); ?></span>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-3 gap-3 mb-2">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-3 text-center border border-white/10">
                    <div class="text-2xl font-bold text-emerald-200" x-text="filteredSurahs.length"></div>
                    <div class="text-[11px] text-emerald-100/70 mt-0.5"><?php echo __('surahs'); ?></div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-3 text-center border border-white/10">
                    <div class="text-2xl font-bold text-emerald-200" x-text="filteredJuz.length"></div>
                    <div class="text-[11px] text-emerald-100/70 mt-0.5"><?php echo __('juzs'); ?></div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-3 text-center border border-white/10">
                    <div class="text-2xl font-bold text-emerald-200" x-text="filteredPages.length"></div>
                    <div class="text-[11px] text-emerald-100/70 mt-0.5"><?php echo __('pages'); ?></div>
                </div>
            </div>

            <!-- Search -->
            <div class="relative mt-4">
                <input type="text" x-model="searchQuery" @input="filterContent()" 
                    placeholder="<?php echo __('search_surah_juz_page'); ?>"
                    class="w-full px-5 py-3.5 pl-12 bg-white/15 backdrop-blur-md border border-white/20 rounded-2xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none text-white placeholder-emerald-200/60 transition-all duration-300">
                <svg class="absolute left-4 top-4 w-5 h-5 text-emerald-200/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <template x-if="searchQuery">
                    <button @click="searchQuery = ''; filterContent()" class="absolute right-4 top-3.5 text-emerald-200/60 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </template>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 -mt-4 space-y-5 pb-24 relative z-10">

        <!-- Continue Reading Card -->
        <div x-show="lastRead" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="relative overflow-hidden rounded-2xl shadow-xl bg-gradient-to-br from-amber-400 via-amber-500 to-orange-500 text-white">
            <div class="absolute inset-0 opacity-20">
                <svg class="w-full h-full" viewBox="0 0 400 100" preserveAspectRatio="none">
                    <circle cx="350" cy="50" r="80" fill="white" opacity="0.3"/>
                    <circle cx="50" cy="100" r="60" fill="white" opacity="0.2"/>
                    <circle cx="200" cy="0" r="40" fill="white" opacity="0.15"/>
                </svg>
            </div>
            <div class="relative p-5">
                <div class="flex items-start justify-between">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-white/25 backdrop-blur-sm rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-amber-100 font-medium"><?php echo __('continue_reading'); ?></p>
                            <p class="text-white font-bold text-lg" x-text="lastRead?.surahName + ' - <?php echo __('verse'); ?> ' + lastRead?.verseNumber"></p>
                            <p class="text-xs text-amber-200" x-text="'<?php echo __('juz'); ?> ' + lastRead?.juz + ', <?php echo __('page'); ?> ' + lastRead?.page"></p>
                        </div>
                    </div>
                    <a :href="'/kuran/sure/' + lastRead?.surahId" 
                        class="flex items-center gap-1.5 bg-white/25 backdrop-blur-sm text-white px-4 py-2.5 rounded-xl hover:bg-white/35 transition-all font-medium text-sm whitespace-nowrap">
                        <?php echo __('continue'); ?>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white dark:bg-gray-800/95 rounded-2xl shadow-xl shadow-emerald-900/5 border border-gray-100 dark:border-gray-700 overflow-hidden backdrop-blur-sm transition-all duration-300">

            <!-- Tabs -->
            <div class="flex relative">
                <div class="absolute bottom-0 left-0 right-0 h-[2px] bg-gray-100 dark:bg-gray-700"></div>
                <template x-for="(tab, index) in tabs" :key="tab.key">
                    <button @click="activeTab = tab.key" 
                        class="flex-1 py-3.5 text-sm font-semibold relative transition-all duration-300"
                        :class="activeTab === tab.key 
                            ? 'text-emerald-600 dark:text-emerald-400' 
                            : 'text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300'">
                        <span class="relative z-10 flex items-center justify-center gap-1.5">
                            <span x-html="tab.icon"></span>
                            <span x-text="tab.label"></span>
                        </span>
                        <div x-show="activeTab === tab.key" 
                            class="absolute bottom-0 left-4 right-4 h-[2px] bg-emerald-500 dark:bg-emerald-400 rounded-full z-20"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="scale-x-0"
                            x-transition:enter-end="scale-x-100"></div>
                    </button>
                </template>
            </div>

            <!-- Surahs Tab -->
            <div x-show="activeTab === 'surahs'" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                class="divide-y divide-gray-50 dark:divide-gray-700/50 max-h-[65vh] overflow-y-auto scroll-smooth">
                <template x-for="(surah, idx) in filteredSurahs" :key="surah.id">
                    <a :href="'/kuran/sure/' + surah.id" 
                        class="flex items-center gap-4 p-4 hover:bg-emerald-50/50 dark:hover:bg-emerald-900/10 transition-all duration-200 group"
                        :style="'animation-delay: ' + (idx * 30) + 'ms'">
                        <!-- Surah Number -->
                        <div class="w-11 h-11 rounded-2xl flex items-center justify-center font-bold text-sm relative flex-shrink-0 transition-all duration-300 group-hover:scale-110"
                            :class="(readStatus[surah.id] || 0) >= surah.verseCount 
                                ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-200 dark:shadow-emerald-900/30' 
                                : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400'">
                            <span x-text="surah.id"></span>
                            <svg x-show="(readStatus[surah.id] || 0) >= surah.verseCount" 
                                class="absolute -top-1 -right-1 w-4 h-4 text-emerald-500 drop-shadow-sm" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <!-- Surah Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800 dark:text-gray-100 text-base leading-tight" x-text="surah.nameAr"></span>
                                <span class="text-gray-500 dark:text-gray-400 text-sm truncate" x-text="surah.nameTr"></span>
                            </div>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-gray-400 dark:text-gray-500" x-text="surah.verseCount + '<?php echo __('verse'); ?>'"></span>
                                <span class="text-gray-300 dark:text-gray-600">·</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium transition-colors"
                                    :class="surah.revelation === 'Mekki' 
                                        ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' 
                                        : 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400'"
                                    x-text="surah.revelation === 'Mekki' ? '<?php echo __("mekki"); ?>' : '<?php echo __("medeni"); ?>'">
                                </span>
                                <template x-if="(readStatus[surah.id] || 0) > 0">
                                    <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400" x-text="(readStatus[surah.id] || 0) + '/' + surah.verseCount"></span>
                                </template>
                            </div>
                            <!-- Progress Bar -->
                            <template x-if="(readStatus[surah.id] || 0) > 0 && (readStatus[surah.id] || 0) < surah.verseCount">
                                <div class="mt-2 w-full h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-500 rounded-full transition-all duration-700 ease-out" 
                                        :style="'width:' + Math.round((readStatus[surah.id] || 0) / surah.verseCount * 100) + '%'"></div>
                                </div>
                            </template>
                        </div>
                        <div class="text-gray-300 dark:text-gray-600 group-hover:text-emerald-500 dark:group-hover:text-emerald-400 transition-colors duration-200">
                            <svg class="w-5 h-5 -translate-x-1 group-hover:translate-x-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                </template>
                <div x-show="filteredSurahs.length === 0" class="p-10 text-center">
                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <p class="text-gray-400 dark:text-gray-500 text-sm"><?php echo __('no_results'); ?></p>
                </div>
            </div>

            <!-- Juz Tab -->
            <div x-show="activeTab === 'juz'" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                class="p-4 max-h-[65vh] overflow-y-auto">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <template x-for="juz in filteredJuz" :key="juz.id">
                        <a :href="'/kuran/cuz/' + juz.id" 
                            class="group relative overflow-hidden bg-gray-50 dark:bg-gray-700/50 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 rounded-2xl p-5 text-center transition-all duration-300 border border-gray-100 dark:border-gray-700 hover:border-emerald-200 dark:hover:border-emerald-800 hover:shadow-lg hover:shadow-emerald-100 dark:hover:shadow-emerald-900/20">
                            <div class="absolute inset-0 bg-gradient-to-b from-emerald-500/0 to-emerald-500/0 group-hover:from-emerald-500/5 group-hover:to-emerald-500/0 transition-all duration-300"></div>
                            <div class="relative">
                                <div class="w-14 h-14 mx-auto mb-2 rounded-full bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400" x-text="juz.id"></span>
                                </div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400 leading-tight font-medium" x-text="juz.surahRange"></div>
                            </div>
                        </a>
                    </template>
                </div>
                <div x-show="filteredJuz.length === 0" class="p-10 text-center">
                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <p class="text-gray-400 dark:text-gray-500 text-sm"><?php echo __('no_results'); ?></p>
                </div>
            </div>

            <!-- Pages Tab -->
            <div x-show="activeTab === 'pages'" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                class="p-4 max-h-[65vh] overflow-y-auto">
                <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2">
                    <template x-for="page in filteredPages" :key="page">
                        <a :href="'/kuran/sayfa/' + page" 
                            class="group relative aspect-square bg-gray-50 dark:bg-gray-700/50 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 rounded-xl flex items-center justify-center transition-all duration-200 border border-gray-100 dark:border-gray-700 hover:border-emerald-200 dark:hover:border-emerald-800 font-medium text-sm text-gray-600 dark:text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:shadow-md hover:scale-105"
                            x-text="page">
                        </a>
                    </template>
                </div>
                <div x-show="filteredPages.length === 0" class="p-10 text-center">
                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <p class="text-gray-400 dark:text-gray-500 text-sm"><?php echo __('no_results'); ?></p>
                </div>
            </div>
        </div>

    </main>

    <script>
        function quranApp() {
            return {
                searchQuery: '',
                activeTab: 'surahs',
                lastRead: null,
                readStatus: <?php echo json_encode($readStatus); ?>,
                tabs: [
                    { key: 'surahs', label: '<?php echo __("surahs"); ?>', icon: '<svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>' },
                    { key: 'juz', label: '<?php echo __("juzs"); ?>', icon: '<svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>' },
                    { key: 'pages', label: '<?php echo __("pages"); ?>', icon: '<svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>' }
                ],
                surahs: [
                    { id: 1, nameAr: '\u0627\u0644\u0641\u0627\u062a\u062d\u0629', nameTr: 'Fatiha', verseCount: 7, revelation: 'Mekki' },
                    { id: 2, nameAr: '\u0627\u0644\u0628\u0642\u0631\u0629', nameTr: 'Bakara', verseCount: 286, revelation: 'Medeni' },
                    { id: 3, nameAr: '\u0622\u0644 \u0639\u0645\u0631\u0627\u0646', nameTr: '\u00c2l-i \u0130mr\u00e2n', verseCount: 200, revelation: 'Medeni' },
                    { id: 4, nameAr: '\u0627\u0644\u0646\u0633\u0627\u0621', nameTr: 'Nis\u00e2', verseCount: 176, revelation: 'Medeni' },
                    { id: 5, nameAr: '\u0627\u0644\u0645\u0627\u0626\u062f\u0629', nameTr: 'M\u00e2ide', verseCount: 120, revelation: 'Medeni' },
                    { id: 6, nameAr: '\u0627\u0644\u0623\u0646\u0639\u0627\u0645', nameTr: 'En\u2019\u00e2m', verseCount: 165, revelation: 'Mekki' },
                    { id: 7, nameAr: '\u0627\u0644\u0623\u0639\u0631\u0627\u0641', nameTr: 'A\u2019r\u00e2f', verseCount: 206, revelation: 'Mekki' },
                    { id: 8, nameAr: '\u0627\u0644\u0623\u0646\u0641\u0627\u0644', nameTr: 'Enf\u00e2l', verseCount: 75, revelation: 'Medeni' },
                    { id: 9, nameAr: '\u0627\u0644\u062a\u0648\u0628\u0629', nameTr: 'Tevbe', verseCount: 129, revelation: 'Medeni' },
                    { id: 10, nameAr: '\u064a\u0648\u0646\u0633', nameTr: 'Y\u00fbnus', verseCount: 109, revelation: 'Mekki' },
                    { id: 11, nameAr: '\u0647\u0648\u062f', nameTr: 'H\u00fbd', verseCount: 123, revelation: 'Mekki' },
                    { id: 12, nameAr: '\u064a\u0648\u0633\u0641', nameTr: 'Y\u00fcsuf', verseCount: 111, revelation: 'Mekki' },
                    { id: 13, nameAr: '\u0627\u0644\u0631\u0639\u062f', nameTr: 'Ra\u2019d', verseCount: 43, revelation: 'Medeni' },
                    { id: 14, nameAr: '\u0625\u0628\u0631\u0627\u0647\u064a\u0645', nameTr: '\u0130brahim', verseCount: 52, revelation: 'Mekki' },
                    { id: 15, nameAr: '\u0627\u0644\u062d\u062c\u0631', nameTr: 'Hicr', verseCount: 99, revelation: 'Mekki' },
                    { id: 16, nameAr: '\u0627\u0644\u0646\u062d\u0644', nameTr: 'Nahl', verseCount: 128, revelation: 'Mekki' },
                    { id: 17, nameAr: '\u0627\u0644\u0625\u0633\u0631\u0627\u0621', nameTr: '\u0130sr\u00e2', verseCount: 111, revelation: 'Mekki' },
                    { id: 18, nameAr: '\u0627\u0644\u0643\u0647\u0641', nameTr: 'Kehf', verseCount: 110, revelation: 'Mekki' },
                    { id: 19, nameAr: '\u0645\u0631\u064a\u0645', nameTr: 'Meryem', verseCount: 98, revelation: 'Mekki' },
                    { id: 20, nameAr: '\u0637\u0647', nameTr: 'T\u00e2h\u00e2', verseCount: 135, revelation: 'Mekki' },
                    { id: 21, nameAr: '\u0627\u0644\u0623\u0646\u0628\u064a\u0627\u0621', nameTr: 'Enbiy\u00e2', verseCount: 112, revelation: 'Mekki' },
                    { id: 22, nameAr: '\u0627\u0644\u062d\u062c', nameTr: 'Hac', verseCount: 78, revelation: 'Medeni' },
                    { id: 23, nameAr: '\u0627\u0644\u0645\u0624\u0645\u0646\u0648\u0646', nameTr: 'M\u00fc\u2019min\u00fbn', verseCount: 118, revelation: 'Mekki' },
                    { id: 24, nameAr: '\u0627\u0644\u0646\u0648\u0631', nameTr: 'N\u00fbr', verseCount: 64, revelation: 'Medeni' },
                    { id: 25, nameAr: '\u0627\u0644\u0641\u0631\u0642\u0627\u0646', nameTr: 'Furk\u00e2n', verseCount: 77, revelation: 'Mekki' },
                    { id: 26, nameAr: '\u0627\u0644\u0634\u0639\u0631\u0627\u0621', nameTr: 'Şuar\u00e2', verseCount: 227, revelation: 'Mekki' },
                    { id: 27, nameAr: '\u0627\u0644\u0646\u0645\u0644', nameTr: 'Neml', verseCount: 93, revelation: 'Mekki' },
                    { id: 28, nameAr: '\u0627\u0644\u0642\u0635\u0635', nameTr: 'Kasas', verseCount: 88, revelation: 'Mekki' },
                    { id: 29, nameAr: '\u0627\u0644\u0639\u0646\u0643\u0628\u0648\u062a', nameTr: 'Ankeb\u00fbt', verseCount: 69, revelation: 'Mekki' },
                    { id: 30, nameAr: '\u0627\u0644\u0631\u0648\u0645', nameTr: 'R\u00fbm', verseCount: 60, revelation: 'Mekki' },
                    { id: 31, nameAr: '\u0644\u0642\u0645\u0627\u0646', nameTr: 'Lokm\u00e2n', verseCount: 34, revelation: 'Mekki' },
                    { id: 32, nameAr: '\u0627\u0644\u0633\u062c\u062f\u0629', nameTr: 'Secde', verseCount: 30, revelation: 'Mekki' },
                    { id: 33, nameAr: '\u0627\u0644\u0623\u062d\u0632\u0627\u0628', nameTr: 'Ahz\u00e2b', verseCount: 73, revelation: 'Medeni' },
                    { id: 34, nameAr: '\u0633\u0628\u0623', nameTr: 'Sebe', verseCount: 54, revelation: 'Mekki' },
                    { id: 35, nameAr: '\u0641\u0627\u0637\u0631', nameTr: 'F\u00e2t\u0131r', verseCount: 45, revelation: 'Mekki' },
                    { id: 36, nameAr: '\u064a\u0633', nameTr: 'Y\u00e2sin', verseCount: 83, revelation: 'Mekki' },
                    { id: 37, nameAr: '\u0627\u0644\u0635\u0627\u0641\u0627\u062a', nameTr: 'S\u00e2ff\u00e2t', verseCount: 182, revelation: 'Mekki' },
                    { id: 38, nameAr: '\u0635', nameTr: 'S\u00e2d', verseCount: 88, revelation: 'Mekki' },
                    { id: 39, nameAr: '\u0627\u0644\u0632\u0645\u0631', nameTr: 'Z\u00fcmer', verseCount: 75, revelation: 'Mekki' },
                    { id: 40, nameAr: '\u063a\u0627\u0641\u0631', nameTr: 'G\u00e2fir', verseCount: 85, revelation: 'Mekki' },
                    { id: 41, nameAr: '\u0641\u0635\u0644\u062a', nameTr: 'Fuss\u0131let', verseCount: 54, revelation: 'Mekki' },
                    { id: 42, nameAr: '\u0627\u0644\u0634\u0648\u0631\u0649', nameTr: 'Ş\u00fb\u00e2', verseCount: 53, revelation: 'Mekki' },
                    { id: 43, nameAr: '\u0627\u0644\u0632\u062e\u0631\u0641', nameTr: 'Zuhruf', verseCount: 89, revelation: 'Mekki' },
                    { id: 44, nameAr: '\u0627\u0644\u062f\u062e\u0627\u0646', nameTr: 'Duh\u00e2n', verseCount: 59, revelation: 'Mekki' },
                    { id: 45, nameAr: '\u0627\u0644\u062c\u0627\u062b\u064a\u0629', nameTr: 'C\u00e2siye', verseCount: 37, revelation: 'Mekki' },
                    { id: 46, nameAr: '\u0627\u0644\u0623\u062d\u0642\u0627\u0641', nameTr: 'Ahk\u00e2f', verseCount: 35, revelation: 'Mekki' },
                    { id: 47, nameAr: '\u0645\u062d\u0645\u062f', nameTr: 'Muhammed', verseCount: 38, revelation: 'Medeni' },
                    { id: 48, nameAr: '\u0627\u0644\u0641\u062a\u062d', nameTr: 'Fetih', verseCount: 29, revelation: 'Medeni' },
                    { id: 49, nameAr: '\u0627\u0644\u062d\u062c\u0631\u0627\u062a', nameTr: 'Hucur\u00e2t', verseCount: 18, revelation: 'Medeni' },
                    { id: 50, nameAr: '\u0642', nameTr: 'K\u00e2f', verseCount: 45, revelation: 'Mekki' },
                    { id: 51, nameAr: '\u0627\u0644\u0630\u0627\u0631\u064a\u0627\u062a', nameTr: 'Z\u00e2riy\u00e2t', verseCount: 60, revelation: 'Mekki' },
                    { id: 52, nameAr: '\u0627\u0644\u0637\u0648\u0631', nameTr: 'T\u00fb', verseCount: 49, revelation: 'Mekki' },
                    { id: 53, nameAr: '\u0627\u0644\u0646\u062c\u0645', nameTr: 'Necm', verseCount: 62, revelation: 'Mekki' },
                    { id: 54, nameAr: '\u0627\u0644\u0642\u0645\u0631', nameTr: 'Kamer', verseCount: 55, revelation: 'Mekki' },
                    { id: 55, nameAr: '\u0627\u0644\u0631\u062d\u0645\u0646', nameTr: 'Rahm\u00e2n', verseCount: 78, revelation: 'Medeni' },
                    { id: 56, nameAr: '\u0627\u0644\u0648\u0627\u0642\u0639\u0629', nameTr: 'V\u00e2k\u0131a', verseCount: 96, revelation: 'Mekki' },
                    { id: 57, nameAr: '\u0627\u0644\u062d\u062f\u064a\u062f', nameTr: 'Had\u00eed', verseCount: 29, revelation: 'Medeni' },
                    { id: 58, nameAr: '\u0627\u0644\u0645\u062c\u0627\u062f\u0644\u0629', nameTr: 'M\u00fc\u00e2dele', verseCount: 22, revelation: 'Medeni' },
                    { id: 59, nameAr: '\u0627\u0644\u062d\u0634\u0631', nameTr: 'Haşr', verseCount: 24, revelation: 'Medeni' },
                    { id: 60, nameAr: '\u0627\u0644\u0645\u0645\u062a\u062d\u0646\u0629', nameTr: 'M\u00fcmtehine', verseCount: 13, revelation: 'Medeni' },
                    { id: 61, nameAr: '\u0627\u0644\u0635\u0641', nameTr: 'Saff', verseCount: 14, revelation: 'Medeni' },
                    { id: 62, nameAr: '\u0627\u0644\u062c\u0645\u0639\u0629', nameTr: 'Cuma', verseCount: 11, revelation: 'Medeni' },
                    { id: 63, nameAr: '\u0627\u0644\u0645\u0646\u0627\u0641\u0642\u0648\u0646', nameTr: 'M\u00fcnapik\u00fbn', verseCount: 11, revelation: 'Medeni' },
                    { id: 64, nameAr: '\u0627\u0644\u062a\u063a\u0627\u0628\u0646', nameTr: 'Tegab\u00fcn', verseCount: 18, revelation: 'Medeni' },
                    { id: 65, nameAr: '\u0627\u0644\u0637\u0644\u0627\u0642', nameTr: 'Tal\u00e2k', verseCount: 12, revelation: 'Medeni' },
                    { id: 66, nameAr: '\u0627\u0644\u062a\u062d\u0631\u064a\u0645', nameTr: 'Tahr\u00eem', verseCount: 12, revelation: 'Medeni' },
                    { id: 67, nameAr: '\u0627\u0644\u0645\u0644\u0643', nameTr: 'M\u00fcl\u00e2k', verseCount: 30, revelation: 'Mekki' },
                    { id: 68, nameAr: '\u0627\u0644\u0642\u0644\u0645', nameTr: 'Kalem', verseCount: 52, revelation: 'Mekki' },
                    { id: 69, nameAr: '\u0627\u0644\u062d\u0627\u0642\u0629', nameTr: 'H\u00e2kka', verseCount: 52, revelation: 'Mekki' },
                    { id: 70, nameAr: '\u0627\u0644\u0645\u0639\u0627\u0631\u062c', nameTr: 'Me\u2019\u00e2ric', verseCount: 44, revelation: 'Mekki' },
                    { id: 71, nameAr: '\u0646\u0648\u062d', nameTr: 'N\u00fbh', verseCount: 28, revelation: 'Mekki' },
                    { id: 72, nameAr: '\u0627\u0644\u062c\u0646', nameTr: 'Cinn', verseCount: 28, revelation: 'Mekki' },
                    { id: 73, nameAr: '\u0627\u0644\u0645\u0632\u0645\u0644', nameTr: 'M\u00fczzemmil', verseCount: 20, revelation: 'Mekki' },
                    { id: 74, nameAr: '\u0627\u0644\u0645\u062f\u062b\u0631', nameTr: 'M\u00fcddessir', verseCount: 56, revelation: 'Mekki' },
                    { id: 75, nameAr: '\u0627\u0644\u0642\u064a\u0627\u0645\u0629', nameTr: 'K\u0131y\u00e2me', verseCount: 40, revelation: 'Mekki' },
                    { id: 76, nameAr: '\u0627\u0644\u0625\u0646\u0633\u0627\u0646', nameTr: '\u0130ns\u00e2n', verseCount: 31, revelation: 'Medeni' },
                    { id: 77, nameAr: '\u0627\u0644\u0645\u0631\u0633\u0644\u0627\u062a', nameTr: 'M\u00fcrsel\u00e2t', verseCount: 50, revelation: 'Mekki' },
                    { id: 78, nameAr: '\u0627\u0644\u0646\u0628\u0623', nameTr: 'Nebe', verseCount: 40, revelation: 'Mekki' },
                    { id: 79, nameAr: '\u0627\u0644\u0646\u0627\u0632\u0639\u0627\u062a', nameTr: 'N\u00e2zi\u2019\u00e2t', verseCount: 46, revelation: 'Mekki' },
                    { id: 80, nameAr: '\u0639\u0628\u0633', nameTr: 'Abese', verseCount: 42, revelation: 'Mekki' },
                    { id: 81, nameAr: '\u0627\u0644\u062a\u0643\u0648\u064a\u0631', nameTr: 'Tekv\u00eer', verseCount: 29, revelation: 'Mekki' },
                    { id: 82, nameAr: '\u0627\u0644\u0627\u0646\u0641\u0637\u0627\u0631', nameTr: '\u0130nfit\u00e2r', verseCount: 19, revelation: 'Mekki' },
                    { id: 83, nameAr: '\u0627\u0644\u0645\u0637\u0641\u0641\u064a\u0646', nameTr: 'M\u00fc\u2019teffif\u00een', verseCount: 36, revelation: 'Mekki' },
                    { id: 84, nameAr: '\u0627\u0644\u0627\u0646\u0634\u0642\u0627\u0642', nameTr: '\u0130nşik\u00e2k', verseCount: 25, revelation: 'Mekki' },
                    { id: 85, nameAr: '\u0627\u0644\u0628\u0631\u0648\u062c', nameTr: 'B\u00fbr\u00fcc', verseCount: 22, revelation: 'Mekki' },
                    { id: 86, nameAr: '\u0627\u0644\u0637\u0627\u0631\u0642', nameTr: 'T\u00e2r\u0131k', verseCount: 17, revelation: 'Mekki' },
                    { id: 87, nameAr: '\u0627\u0644\u0623\u0639\u0644\u0649', nameTr: 'A\u2019l\u00e2', verseCount: 19, revelation: 'Mekki' },
                    { id: 88, nameAr: '\u0627\u0644\u063a\u0627\u0634\u064a\u0629', nameTr: 'G\u00e2şiye', verseCount: 26, revelation: 'Mekki' },
                    { id: 89, nameAr: '\u0627\u0644\u0641\u062c\u0631', nameTr: 'Fecr', verseCount: 30, revelation: 'Mekki' },
                    { id: 90, nameAr: '\u0627\u0644\u0628\u0644\u062f', nameTr: 'Bel\u00e2d', verseCount: 20, revelation: 'Mekki' },
                    { id: 91, nameAr: '\u0627\u0644\u0634\u0645\u0633', nameTr: 'Şems', verseCount: 15, revelation: 'Mekki' },
                    { id: 92, nameAr: '\u0627\u0644\u0644\u064a\u0644', nameTr: 'Leyl', verseCount: 21, revelation: 'Mekki' },
                    { id: 93, nameAr: '\u0627\u0644\u0636\u062d\u0649', nameTr: 'Duha', verseCount: 11, revelation: 'Mekki' },
                    { id: 94, nameAr: '\u0627\u0644\u0634\u0631\u062d', nameTr: '\u0130nşir\u00e2h', verseCount: 8, revelation: 'Mekki' },
                    { id: 95, nameAr: '\u0627\u0644\u062a\u064a\u0646', nameTr: 'T\u00een', verseCount: 8, revelation: 'Mekki' },
                    { id: 96, nameAr: '\u0627\u0644\u0639\u0644\u0642', nameTr: 'Alak', verseCount: 19, revelation: 'Mekki' },
                    { id: 97, nameAr: '\u0627\u0644\u0642\u062f\u0631', nameTr: 'Kadir', verseCount: 5, revelation: 'Mekki' },
                    { id: 98, nameAr: '\u0627\u0644\u0628\u064a\u0646\u0629', nameTr: 'Beyyine', verseCount: 8, revelation: 'Medeni' },
                    { id: 99, nameAr: '\u0627\u0644\u0632\u0644\u0632\u0644\u0629', nameTr: 'Zilz\u00e2l', verseCount: 8, revelation: 'Medeni' },
                    { id: 100, nameAr: '\u0627\u0644\u0639\u0627\u062f\u064a\u0627\u062a', nameTr: '\u00c2diy\u00e2t', verseCount: 11, revelation: 'Mekki' },
                    { id: 101, nameAr: '\u0627\u0644\u0642\u0627\u0631\u0639\u0629', nameTr: 'K\u00e2ria', verseCount: 11, revelation: 'Mekki' },
                    { id: 102, nameAr: '\u0627\u0644\u062a\u0643\u0627\u062b\u0631', nameTr: 'Tek\u00e2s\u00fcr', verseCount: 8, revelation: 'Mekki' },
                    { id: 103, nameAr: '\u0627\u0644\u0639\u0635\u0631', nameTr: 'Asr', verseCount: 3, revelation: 'Mekki' },
                    { id: 104, nameAr: '\u0627\u0644\u0647\u0645\u0632\u0629', nameTr: 'H\u00fcmeze', verseCount: 9, revelation: 'Mekki' },
                    { id: 105, nameAr: '\u0627\u0644\u0641\u064a\u0644', nameTr: 'F\u00eel', verseCount: 5, revelation: 'Mekki' },
                    { id: 106, nameAr: '\u0642\u0631\u064a\u0634', nameTr: 'Kureyş', verseCount: 4, revelation: 'Mekki' },
                    { id: 107, nameAr: '\u0627\u0644\u0645\u0627\u0639\u0648\u0646', nameTr: 'M\u00e2\u00fbn', verseCount: 7, revelation: 'Mekki' },
                    { id: 108, nameAr: '\u0627\u0644\u0643\u0648\u062b\u0631', nameTr: 'Kevser', verseCount: 3, revelation: 'Mekki' },
                    { id: 109, nameAr: '\u0627\u0644\u0643\u0627\u0641\u0631\u0648\u0646', nameTr: 'K\u00e2fir\u00fbn', verseCount: 6, revelation: 'Mekki' },
                    { id: 110, nameAr: '\u0627\u0644\u0646\u0635\u0631', nameTr: 'Nasr', verseCount: 3, revelation: 'Medeni' },
                    { id: 111, nameAr: '\u0627\u0644\u0645\u0633\u062f', nameTr: 'Tebbet', verseCount: 5, revelation: 'Mekki' },
                    { id: 112, nameAr: '\u0627\u0644\u0625\u062e\u0644\u0627\u0635', nameTr: '\u0130hl\u00e2s', verseCount: 4, revelation: 'Mekki' },
                    { id: 113, nameAr: '\u0627\u0644\u0641\u0644\u0642', nameTr: 'Felak', verseCount: 5, revelation: 'Mekki' },
                    { id: 114, nameAr: '\u0627\u0644\u0646\u0627\u0633', nameTr: 'N\u00e2s', verseCount: 6, revelation: 'Mekki' }
                ],
                juz: [
                    { id: 1, name: '<?php echo __("juz"); ?> 1', surahRange: 'Fatiha - Bakara 141' },
                    { id: 2, name: '<?php echo __("juz"); ?> 2', surahRange: 'Bakara 142 - 252' },
                    { id: 3, name: '<?php echo __("juz"); ?> 3', surahRange: 'Bakara 253 - Âl-i İmrân 92' },
                    { id: 4, name: '<?php echo __("juz"); ?> 4', surahRange: 'Âl-i İmrân 93 - Nisâ 23' },
                    { id: 5, name: '<?php echo __("juz"); ?> 5', surahRange: 'Nisâ 24 - 147' },
                    { id: 6, name: '<?php echo __("juz"); ?> 6', surahRange: 'Nisâ 148 - Mâide 81' },
                    { id: 7, name: '<?php echo __("juz"); ?> 7', surahRange: 'Mâide 82 - En\u2019âm 110' },
                    { id: 8, name: '<?php echo __("juz"); ?> 8', surahRange: 'En\u2019âm 111 - A\u2019râf 87' },
                    { id: 9, name: '<?php echo __("juz"); ?> 9', surahRange: 'A\u2019râf 88 - Enfâl 40' },
                    { id: 10, name: '<?php echo __("juz"); ?> 10', surahRange: 'Enfâl 41 - Tevbe 92' },
                    { id: 11, name: '<?php echo __("juz"); ?> 11', surahRange: 'Tevbe 93 - Hûd 5' },
                    { id: 12, name: '<?php echo __("juz"); ?> 12', surahRange: 'Hûd 6 - Yûsuf 52' },
                    { id: 13, name: '<?php echo __("juz"); ?> 13', surahRange: 'Yûsuf 53 - İbrahim 52' },
                    { id: 14, name: '<?php echo __("juz"); ?> 14', surahRange: 'Hicr 1 - Nahl 128' },
                    { id: 15, name: '<?php echo __("juz"); ?> 15', surahRange: 'İsrâ 1 - Kehf 74' },
                    { id: 16, name: '<?php echo __("juz"); ?> 16', surahRange: 'Kehf 75 - Tâhâ 135' },
                    { id: 17, name: '<?php echo __("juz"); ?> 17', surahRange: 'Enbiyâ 1 - Hac 78' },
                    { id: 18, name: '<?php echo __("juz"); ?> 18', surahRange: 'Mü\u2019minûn 1 - Furkân 20' },
                    { id: 19, name: '<?php echo __("juz"); ?> 19', surahRange: 'Furkân 21 - Nûr 20' },
                    { id: 20, name: '<?php echo __("juz"); ?> 20', surahRange: 'Furkân 21 - Sâd 88' },
                    { id: 21, name: '<?php echo __("juz"); ?> 21', surahRange: 'Zümer 1 - Fussılet 46' },
                    { id: 22, name: '<?php echo __("juz"); ?> 22', surahRange: 'Fussılet 47 - Zuher 54' },
                    { id: 23, name: '<?php echo __("juz"); ?> 23', surahRange: 'Zuher 55 - Furkân 20' },
                    { id: 24, name: '<?php echo __("juz"); ?> 24', surahRange: 'Nûr 61 - Furkân 20' },
                    { id: 25, name: '<?php echo __("juz"); ?> 25', surahRange: 'Furkân 21 - Zümer 31' },
                    { id: 26, name: '<?php echo __("juz"); ?> 26', surahRange: 'Zümer 32 - Hac 78' },
                    { id: 27, name: '<?php echo __("juz"); ?> 27', surahRange: 'Mü\u2019minûn 1 - Sebe 22' },
                    { id: 28, name: '<?php echo __("juz"); ?> 28', surahRange: 'Sebe 23 - Fâtır 45' },
                    { id: 29, name: '<?php echo __("juz"); ?> 29', surahRange: 'Yâsin 21 - Zâriyât 30' },
                    { id: 30, name: '<?php echo __("juz"); ?> 30', surahRange: 'Nâs 1 - Nâs 6' }
                ],
                pages: Array.from({ length: 604 }, (_, i) => i + 1),

                get filteredSurahs() {
                    if (!this.searchQuery) return this.surahs;
                    const q = this.searchQuery.toLowerCase();
                    return this.surahs.filter(s =>
                        s.nameTr.toLowerCase().includes(q) ||
                        s.nameAr.includes(q) ||
                        String(s.id).includes(q)
                    );
                },

                get filteredJuz() {
                    if (!this.searchQuery) return this.juz;
                    const q = this.searchQuery.toLowerCase();
                    return this.juz.filter(j =>
                        j.name.toLowerCase().includes(q) ||
                        String(j.id).includes(q)
                    );
                },

                get filteredPages() {
                    if (!this.searchQuery) return this.pages;
                    const q = this.searchQuery.toLowerCase().replace('<?php echo __("page"); ?> ', '');
                    return this.pages.filter(p => String(p).includes(q));
                },

                filterContent() {}
            };
        }
    </script>
</div>