<div x-data="hadithApp()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Hadisler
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
                <span class="text-gold-300 font-semibold text-sm">Günün Hadisi</span>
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
            <input type="text" x-model="searchQuery" @input="filterHadiths()" placeholder="Hadis ara..."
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
            <p class="text-gray-500">Sonuç bulunamadı</p>
        </div>
    </main>

    <script>
        function hadithApp() {
            return {
                searchQuery: '',
                selectedCategory: null,
                dailyHadith: {
                    arabic: 'إِنَّمَا الْأَعْمَالُ بِالنِّيَّاتِ',
                    translation: 'Ameller niyetlere göredir.',
                    source: 'Buhâri, Müslim',
                    narrator: 'Ömer bin Hattab (r.a.)'
                },
                categories: [
                    { id: 1, name: 'İman' }, { id: 2, name: 'Namaz' }, { id: 3, name: 'Oruç' },
                    { id: 4, name: 'Zekât' }, { id: 5, name: 'Ahlâk' }, { id: 6, name: 'Sabır' },
                    { id: 7, name: 'Şükür' }, { id: 8, name: 'Aile' }, { id: 9, name: 'Ticaret' },
                    { id: 10, name: 'Komşuluk' }, { id: 11, name: 'İlim' }, { id: 12, name: 'Dua' }
                ],
                hadiths: [
                    { id: 1, text: 'İman etmedikçe cennete giremezsiniz. Birbirinizi sevmedik de iman etmiş olamazsınız.', category: 'İman', source: 'Müslim', narrator: 'Enes (r.a.)' },
                    { id: 2, text: 'Beş vakit namaz, bir Müslüman ile Allah arasındaki雷kettir.', category: 'Namaz', source: 'Buhâri, Müslim', narrator: 'Ömer (r.a.)' },
                    { id: 3, text: 'Oruç, cehennem ateşinden bir kalkandır.', category: 'Oruç', source: 'Buhâri', narrator: 'Ebu Hüreyre (r.a.)' },
                    { id: 4, text: 'Zekât, malın temizleyicisidir.', category: 'Zekât', source: 'Ebu Davud, Tirmizi', narrator: 'Abdullah b. Mesud (r.a.)' },
                    { id: 5, text: 'En hayırlınız ahlâkı en güzel olanınızdır.', category: 'Ahlâk', source: 'Buhâri, Müslim', narrator: 'Ebu Hüreyre (r.a.)' },
                    { id: 6, text: 'Sabır, acı bir şeyin yudumlanması gibidir.', category: 'Sabır', source: 'Tirmizi', narrator: 'Enes (r.a.)' },
                    { id: 7, text: 'Allah\'a şükreden kimse, kendi lehine çalışmış olur.', category: 'Şükür', source: 'İbn Mâce', narrator: 'Ebu Umame (r.a.)' },
                    { id: 8, text: 'Sizin en hayırlınız, ailesine en hayırlı olanınızdır.', category: 'Aile', source: 'Tirmizi', numerator: 'Üsame b. Zeyd (r.a.)' },
                    { id: 9, text: 'Doğru ve dürüst tüccar, peygamberler, sıddıklar ve şehitlerle beraberdir.', category: 'Ticaret', source: 'Tirmizi', narrator: 'Ebu Ümame (r.a.)' },
                    { id: 10, text: 'Müslüman, dilinden ve elinden Müslümanların güvende olduğu kimsedir.', category: 'Komşuluk', source: 'Buhâri, Müslim', narrator: 'Abdullah b. Amr (r.a.)' },
                    { id: 11, text: 'İlim talep etmek her Müslümanına farzdır.', category: 'İlim', source: 'İbn Mâce', narrator: 'Ebu Hüreyre (r.a.)' },
                    { id: 12, text: 'Dua, ibadetin özüdür.', category: 'Dua', source: 'Tirmizi', narrator: 'Enes (r.a.)' },
                    { id: 13, text: 'Güzel söz sadakadır.', category: 'Ahlâk', source: 'Buhâri, Müslim', narrator: 'Ebu Hüreyre (r.a.)' },
                    { id: 14, text: 'Komşusu açken kendisi tok yatan bizden değildir.', category: 'Komşuluk', source: 'Buhâri', narrator: 'Ebu Hüreyre (r.a.)' },
                    { id: 15, text: 'Sabır, imanın yarısıdır.', category: 'Sabır', source: 'Müslim', narrator: 'Ebu Hüreyre (r.a.)' }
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
