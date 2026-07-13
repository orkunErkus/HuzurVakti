<div x-data="hadithDetail()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <a href="/hadis" class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Hadisler
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Hadith Title -->
        <div class="text-center">
            <h1 class="text-2xl font-bold text-gray-800" x-text="hadith.title"></h1>
            <p class="text-emerald-600 mt-1" x-text="hadith.category"></p>
        </div>

        <!-- Arabic Text -->
        <div x-show="hadith.arabic" class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
                <span class="font-medium text-gray-700">Arapça Metin</span>
            </div>
            <p class="text-right text-2xl leading-loose font-arabic text-gray-800" x-text="hadith.arabic"></p>
        </div>

        <!-- Turkish Translation -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
                <span class="font-medium text-gray-700">Türkçe Çevirisi</span>
            </div>
            <p class="text-lg leading-relaxed text-gray-800" x-text="hadith.translation"></p>
        </div>

        <!-- Source Info -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Kaynak Bilgisi</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-500 mb-1">Kaynak</p>
                    <p class="font-medium text-gray-800" x-text="hadith.source"></p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-500 mb-1">Kitap</p>
                    <p class="font-medium text-gray-800" x-text="hadith.book"></p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-500 mb-1">Bab</p>
                    <p class="font-medium text-gray-800" x-text="hadith.chapter"></p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-500 mb-1">Hadis Numarası</p>
                    <p class="font-medium text-gray-800" x-text="hadith.hadithNumber"></p>
                </div>
            </div>
        </div>

        <!-- Narrator -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Raviler</p>
                    <p class="font-semibold text-gray-800" x-text="hadith.narrator"></p>
                </div>
            </div>
        </div>

        <!-- Reliability Note -->
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-medium text-emerald-800 mb-1">Hadis Güvenilirliği</p>
                    <p class="text-sm text-emerald-700" x-text="hadith.reliability"></p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3">
            <button @click="shareHadith()"
                class="flex-1 py-3 px-4 bg-white border border-gray-200 rounded-xl font-medium text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                </svg>
                Paylaş
            </button>
            <button @click="isFavorite = !isFavorite"
                class="py-3 px-4 rounded-xl font-medium transition flex items-center justify-center gap-2"
                :class="isFavorite ? 'bg-red-50 border border-red-200 text-red-600' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50'">
                <svg class="w-5 h-5" :class="isFavorite ? 'fill-current' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <span x-text="isFavorite ? 'Favorilerden Çıkar' : 'Favorilere Ekle'"></span>
            </button>
        </div>
    </main>

    <script>
        function hadithDetail() {
            return {
                isFavorite: false,
                hadith: {
                    title: 'Ameller Niyetlere Göredir',
                    category: 'İman',
                    arabic: 'إِنَّمَا الْأَعْمَالُ بِالنِّيَّاتِ وَإِنَّمَا لِكُلِّ امْرِئٍ مَا نَوَى',
                    translation: 'Ameller niyetlere göredir. Herkese niyet ettiği şey vardır.',
                    source: 'Buhâri, Müslim',
                    book: 'Buhâri, İman',
                    chapter: 'Niyet etmenin fazileti',
                    hadithNumber: '1',
                    narrator: 'Ömer bin Hattab (r.a.)',
                    reliability: 'Sahih hadisler arasındadır. Buhâri ve Müslim\'in ortak hadisidir.'
                },

                shareHadith() {
                    if (navigator.share) {
                        navigator.share({
                            title: this.hadith.title,
                            text: this.hadith.translation + '\n\nKaynak: ' + this.hadith.source,
                            url: window.location.href
                        });
                    } else {
                        navigator.clipboard.writeText(this.hadith.translation + '\n\nKaynak: ' + this.hadith.source);
                        alert('Hadis panoya kopyalandı!');
                    }
                }
            };
        }
    </script>
</div>
