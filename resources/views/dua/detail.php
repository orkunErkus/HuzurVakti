<div x-data="duaDetail()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <a href="/dua" class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Dualar
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Dua Title -->
        <div class="text-center">
            <h1 class="text-2xl font-bold text-gray-800" x-text="dua.title"></h1>
            <p class="text-emerald-600 mt-1" x-text="dua.category"></p>
        </div>

        <!-- Arabic Text -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                    </svg>
                    <span class="font-medium text-gray-700">Arapça Metin</span>
                </div>
            </div>
            <p class="text-right text-3xl leading-loose font-arabic text-gray-800" x-text="dua.arabic"></p>
        </div>

        <!-- Pronunciation -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                </svg>
                <span class="font-medium text-gray-700">Okunuş</span>
            </div>
            <p class="text-lg text-gray-600 italic leading-relaxed" x-text="dua.pronunciation"></p>
        </div>

        <!-- Turkish Translation -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
                <span class="font-medium text-gray-700">Türkçe Çevirisi</span>
            </div>
            <p class="text-lg leading-relaxed text-gray-800" x-text="dua.translation"></p>
        </div>

        <!-- Source -->
        <div class="bg-gray-50 rounded-2xl p-6">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span class="font-medium text-gray-700">Kaynak</span>
            </div>
            <p class="text-gray-600" x-text="dua.source"></p>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3">
            <button @click="shareDua()"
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
            <button @click="toggleAudio()"
                class="py-3 px-4 rounded-xl font-medium transition flex items-center justify-center gap-2"
                :class="isPlaying ? 'bg-emerald-50 border border-emerald-200 text-emerald-600' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50'">
                <svg x-show="!isPlaying" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <svg x-show="isPlaying" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                </svg>
                <span x-text="isPlaying ? 'Durdur' : 'Dinle'"></span>
            </button>
        </div>
    </main>

    <script>
        function duaDetail() {
            return {
                isFavorite: false,
                isPlaying: false,
                dua: {
                    title: 'Sabah Duaları',
                    category: 'Sabah',
                    arabic: 'أَصْبَحْنَا وَأَصْبَحَ الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ',
                    pronunciation: 'Asbahna ve ahsahel mülkü lillâh, vel hamdü lillâh, lâ ilâhe illallâhü vehdehû lâ şerîkeh leh, lehül mülkü ve lehül hamdü ve hüve alâ külli şey\'in kadîr.',
                    translation: 'Sabahladık ve mülk Allah\'a aittir. Hamd Allah\'a mahsustur. Allah\'tan başka ilah yoktur. O birdir, ortağı yoktur. Mülk O\'nundur, hamd O\'nundur ve O her şeye kadirdir.',
                    source: 'Ebu Davud, Tirmizi'
                },

                shareDua() {
                    if (navigator.share) {
                        navigator.share({
                            title: this.dua.title,
                            text: this.dua.arabic + '\n\n' + this.dua.translation + '\n\nKaynak: ' + this.dua.source,
                            url: window.location.href
                        });
                    } else {
                        navigator.clipboard.writeText(this.dua.arabic + '\n\n' + this.dua.translation + '\n\nKaynak: ' + this.dua.source);
                        alert('Dua panoya kopyalandı!');
                    }
                },

                toggleAudio() {
                    this.isPlaying = !this.isPlaying;
                }
            };
        }
    </script>
</div>
