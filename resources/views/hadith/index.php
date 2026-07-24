<div x-data="hadithApp()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <?php echo __('hadiths'); ?>
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Hadis-i Şerif -->
        <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-gold-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span class="text-gold-300 font-semibold text-sm"><?php echo __('daily_hadith'); ?></span>
            </div>
            <p class="text-lg leading-relaxed font-arabic mb-3" x-text="dailyHadith.arabic"></p>
            <p class="text-emerald-100 leading-relaxed mb-3" x-text="dailyHadith.translation"></p>
            <div class="flex items-center gap-2 text-emerald-200 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-text="dailyHadith.source + ' - ' + dailyHadith.narrator"></span>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="relative">
            <input type="text" x-model="searchQuery" @input="filterHadiths()" placeholder="<?php echo __('hadith_search_placeholder'); ?>"
                class="w-full px-4 py-3 pl-12 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none shadow-sm transition">
            <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        <!-- Categories -->
        <div class="flex gap-2 overflow-x-auto pb-2 -mx-4 px-4">
            <template x-for="cat in categories" :key="cat.id">
                <button @click="selectedCategory = selectedCategory === cat.id ? null : cat.id"
                    class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all"
                    :class="selectedCategory === cat.id ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200 hover:bg-emerald-50'"
                    x-text="cat.name">
                </button>
            </template>
        </div>

        <!-- Hadith Cards -->
        <div class="space-y-4">
            <template x-for="hadith in filteredHadiths" :key="hadith.id">
                <a :href="'/hadis/' + hadith.id"
                    class="block bg-white rounded-2xl shadow-md p-4 hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-emerald-200">
                    <div class="flex items-start justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700"
                            x-text="hadith.category"></span>
                        <span class="text-xs text-gray-400" x-text="hadith.source"></span>
                    </div>
                    <p class="text-gray-800 font-medium leading-relaxed mb-3 line-clamp-3" x-text="hadith.text"></p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span x-text="hadith.narrator"></span>
                        </div>
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="filteredHadiths.length === 0" class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-500"><?php echo __('no_results'); ?></p>
        </div>
    </main>

    <script>
        function hadithApp() {
            return {
                searchQuery: '',
                selectedCategory: null,
                dailyHadith: {
                    arabic: 'إِنَّمَا الْأَعْمَالُ بِالنِّيَّاتِ',
                    translation: '<?php echo __('daily_hadith_translation'); ?>',
                    source: '<?php echo __('daily_hadith_source'); ?>',
                    narrator: '<?php echo __('daily_hadith_narrator'); ?>'
                },
                categories: [
                    { id: 1, name: '<?php echo __('cat_iman'); ?>' }, { id: 2, name: '<?php echo __('cat_namaz'); ?>' }, { id: 3, name: '<?php echo __('cat_oruc'); ?>' },
                    { id: 4, name: '<?php echo __('cat_zekat'); ?>' }, { id: 5, name: '<?php echo __('cat_ahlak'); ?>' }, { id: 6, name: '<?php echo __('cat_sabir'); ?>' },
                    { id: 7, name: '<?php echo __('cat_sukur'); ?>' }, { id: 8, name: '<?php echo __('cat_aile'); ?>' }, { id: 9, name: '<?php echo __('cat_ticaret'); ?>' },
                    { id: 10, name: '<?php echo __('cat_komsuluk'); ?>' }, { id: 11, name: '<?php echo __('cat_ilm'); ?>' }, { id: 12, name: '<?php echo __('cat_dua'); ?>' }
                ],
                hadiths: [
                    { id: 1, text: '<?php echo __('hadith_1_text'); ?>', category: '<?php echo __('cat_iman'); ?>', source: '<?php echo __('source_muslim'); ?>', narrator: '<?php echo __('narrator_enes'); ?>' },
                    { id: 2, text: '<?php echo __('hadith_2_text'); ?>', category: '<?php echo __('cat_namaz'); ?>', source: '<?php echo __('source_buhari_muslim'); ?>', narrator: '<?php echo __('narrator_omer'); ?>' },
                    { id: 3, text: '<?php echo __('hadith_3_text'); ?>', category: '<?php echo __('cat_oruc'); ?>', source: '<?php echo __('source_buhari'); ?>', narrator: '<?php echo __('narrator_ebu_hureyre'); ?>' },
                    { id: 4, text: '<?php echo __('hadith_4_text'); ?>', category: '<?php echo __('cat_zekat'); ?>', source: '<?php echo __('source_ebu_davud_tirmizi'); ?>', narrator: '<?php echo __('narrator_abdullah_mesud'); ?>' },
                    { id: 5, text: '<?php echo __('hadith_5_text'); ?>', category: '<?php echo __('cat_ahlak'); ?>', source: '<?php echo __('source_buhari_muslim'); ?>', narrator: '<?php echo __('narrator_ebu_hureyre'); ?>' },
                    { id: 6, text: '<?php echo __('hadith_6_text'); ?>', category: '<?php echo __('cat_sabir'); ?>', source: '<?php echo __('source_tirmizi'); ?>', narrator: '<?php echo __('narrator_enes'); ?>' },
                    { id: 7, text: '<?php echo __('hadith_7_text'); ?>', category: '<?php echo __('cat_sukur'); ?>', source: '<?php echo __('source_ibn_mace'); ?>', narrator: '<?php echo __('narrator_ebu_umame'); ?>' },
                    { id: 8, text: '<?php echo __('hadith_8_text'); ?>', category: '<?php echo __('cat_aile'); ?>', source: '<?php echo __('source_tirmizi'); ?>', numerator: '<?php echo __('narrator_usame'); ?>' },
                    { id: 9, text: '<?php echo __('hadith_9_text'); ?>', category: '<?php echo __('cat_ticaret'); ?>', source: '<?php echo __('source_tirmizi'); ?>', narrator: '<?php echo __('narrator_ebu_umame'); ?>' },
                    { id: 10, text: '<?php echo __('hadith_10_text'); ?>', category: '<?php echo __('cat_komsuluk'); ?>', source: '<?php echo __('source_buhari_muslim'); ?>', narrator: '<?php echo __('narrator_abdullah_amr'); ?>' },
                    { id: 11, text: '<?php echo __('hadith_11_text'); ?>', category: '<?php echo __('cat_ilm'); ?>', source: '<?php echo __('source_ibn_mace'); ?>', narrator: '<?php echo __('narrator_ebu_hureyre'); ?>' },
                    { id: 12, text: '<?php echo __('hadith_12_text'); ?>', category: '<?php echo __('cat_dua'); ?>', source: '<?php echo __('source_tirmizi'); ?>', narrator: '<?php echo __('narrator_enes'); ?>' },
                    { id: 13, text: '<?php echo __('hadith_13_text'); ?>', category: '<?php echo __('cat_ahlak'); ?>', source: '<?php echo __('source_buhari_muslim'); ?>', narrator: '<?php echo __('narrator_ebu_hureyre'); ?>' },
                    { id: 14, text: '<?php echo __('hadith_14_text'); ?>', category: '<?php echo __('cat_komsuluk'); ?>', source: '<?php echo __('source_buhari'); ?>', narrator: '<?php echo __('narrator_ebu_hureyre'); ?>' },
                    { id: 15, text: '<?php echo __('hadith_15_text'); ?>', category: '<?php echo __('cat_sabir'); ?>', source: '<?php echo __('source_muslim'); ?>', narrator: '<?php echo __('narrator_ebu_hureyre'); ?>' }
                ],

                get filteredHadiths() {
                    let result = this.hadiths;
                    if (this.selectedCategory) {
                        const catName = this.categories.find(c => c.id === this.selectedCategory)?.name;
                        result = result.filter(h => h.category === catName);
                    }
                    if (this.searchQuery) {
                        const q = this.searchQuery.toLowerCase();
                        result = result.filter(h =>
                            h.text.toLowerCase().includes(q) ||
                            h.category.toLowerCase().includes(q) ||
                            h.narrator.toLowerCase().includes(q)
                        );
                    }
                    return result;
                },

                filterHadiths() {}
            };
        }
    </script>
</div>
