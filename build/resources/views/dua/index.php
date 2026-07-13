<div x-data="duaApp()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                Dualar
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Günün Duası -->
        <div class="bg-gradient-to-br from-gold-100 to-gold-50 border border-gold-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-gold-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span class="text-gold-700 font-semibold text-sm">Günün Duası</span>
            </div>
            <p class="text-right text-xl leading-loose font-arabic text-gold-900 mb-3" x-text="dailyDua.arabic"></p>
            <p class="text-gold-800 font-medium mb-2" x-text="dailyDua.translation"></p>
            <p class="text-sm text-gold-600" x-text="dailyDua.source"></p>
        </div>

        <!-- Search Bar -->
        <div class="relative">
            <input type="text" x-model="searchQuery" @input="filterDuas()" placeholder="Dua ara..."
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

        <!-- Dua Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <template x-for="dua in filteredDuas" :key="dua.id">
                <a :href="'/dua/' + dua.id"
                    class="block bg-white rounded-2xl shadow-md p-5 hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-emerald-200 group">
                    <div class="flex items-start justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700"
                            x-text="dua.category"></span>
                        <svg class="w-5 h-5 text-emerald-400 group-hover:text-emerald-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2" x-text="dua.title"></h3>
                    <p class="text-right text-lg font-arabic text-gray-600 line-clamp-2" x-text="dua.arabicSnippet"></p>
                </a>
            </template>
        </div>
    </main>

    <script>
        function duaApp() {
            return {
                searchQuery: '',
                selectedCategory: null,
                dailyDua: {
                    arabic: 'رَبَّنَا آتِنَا فِي الدُّنْيَا حَسَنَةً وَفِي الْآخِرَةِ حَسَنَةً وَقِنَا عَذَابَ النَّارِ',
                    translation: 'Rabbimiz! Bize dünyada da iyilik ver, ahirette de iyilik ver ve bizi ateş azabından koru!',
                    source: 'Bakara Suresi, 201. Ayet'
                },
                categories: [
                    { id: 1, name: 'Sabah' }, { id: 2, name: 'Akşam' }, { id: 3, name: 'Namaz Sonrası' },
                    { id: 4, name: 'Yemek' }, { id: 5, name: 'Yolculuk' }, { id: 6, name: 'Hastalık' },
                    { id: 7, name: 'Yağmur' }, { id: 8, name: 'İstihare' }, { id: 9, name: 'Ramazan' },
                    { id: 10, name: 'Hac ve Umre' }, { id: 11, name: 'Tövbe' }, { id: 12, name: 'Şükür' }
                ],
                duas: [
                    { id: 1, title: 'Sabah Duaları', category: 'Sabah', arabicSnippet: 'أَصْبَحْنَا وَأَصْبَحَ الْمُلْكُ لِلَّهِ' },
                    { id: 2, title: 'Akşam Duaları', category: 'Akşam', arabicSnippet: 'أَمْسَيْنَا وَأَمْسَى الْمُلْكُ لِلَّهِ' },
                    { id: 3, title: 'Namaz Sonrası Tespih', category: 'Namaz Sonrası', arabicSnippet: 'سُبْحَانَ اللَّهِ وَالْحَمْدُ لِلَّهِ' },
                    { id: 4, title: 'Yemek Duası', category: 'Yemek', arabicSnippet: 'بِسْمِ اللَّهِ وَعَلَى بَرَكَةِ اللَّهِ' },
                    { id: 5, title: 'Yolculuk Duası', category: 'Yolculuk', arabicSnippet: 'سُبْحَانَ الَّذِي سَخَّرَ لَنَا هَذَا' },
                    { id: 6, title: 'Hasta Ziyareti Duası', category: 'Hastalık', arabicSnippet: 'أَسْأَلُ اللَّهَ الْعَظِيمَ رَبَّ الْعَرْشِ الْعَظِيمِ' },
                    { id: 7, title: 'Yağmur Duası', category: 'Yağmur', arabicSnippet: 'اللَّهُمَّ صَيِّبًا نَافِعًا' },
                    { id: 8, title: 'İstihare Namazı', category: 'İstihare', arabicSnippet: 'اللَّهُمَّ إِنِّي أَسْتَخِيرُكَ بِعِلْمِكَ' },
                    { id: 9, title: 'Teravih Namazı Duaları', category: 'Ramazan', arabicSnippet: 'اللَّهُمَّ اشْرَحْ لِي صَدْرِي' },
                    { id: 10, title: 'Hac Duaları', category: 'Hac ve Umre', arabicSnippet: 'لَبَّيْكَ اللَّهُمَّ لَبَّيْكَ' },
                    { id: 11, title: 'Tövbe Duası', category: 'Tövbe', arabicSnippet: 'أَسْتَغْفِرُ اللَّهَ الْعَظِيمَ الَّذِي لَا إِلَهَ إِلَّا هُوَ' },
                    { id: 12, title: 'Şükür Duası', category: 'Şükür', arabicSnippet: 'الْحَمْدُ لِلَّهِ الَّذِي أَحْيَانَا بَعْدَ مَا أَمَاتَنَا' },
                    { id: 13, title: 'Kur\'an Tilaveti Sonrası', category: 'Namaz Sonrası', arabicSnippet: 'اللَّهُمَّ ارْحَمْنِي بِالْقُرْآنِ' },
                    { id: 14, title: 'Uykudan Uyanma Duası', category: 'Sabah', arabicSnippet: 'الْحَمْدُ لِلَّهِ الَّذِي أَحْيَانَا بَعْدَ مَا أَمَاتَنَا' },
                    { id: 15, title: 'Yatma Duası', category: 'Akşam', arabicSnippet: 'بِاسْمِكَ اللَّهُمَّ أَمُوتُ وَأَحْيَا' }
                ],

                get filteredDuas() {
                    let result = this.duas;
                    if (this.selectedCategory) {
                        const catName = this.categories.find(c => c.id === this.selectedCategory)?.name;
                        result = result.filter(d => d.category === catName);
                    }
                    if (this.searchQuery) {
                        const q = this.searchQuery.toLowerCase();
                        result = result.filter(d =>
                            d.title.toLowerCase().includes(q) ||
                            d.category.toLowerCase().includes(q)
                        );
                    }
                    return result;
                },

                filterDuas() {}
            };
        }
    </script>
</div>
