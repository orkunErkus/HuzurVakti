<div x-data="surahPage()" x-init="init()">

    <!-- Header -->
    <header class="sticky top-0 z-50 shadow-lg transition-colors duration-300"
        :class="{'bg-white border-b border-gray-200': theme === 'light', 'bg-gray-800 border-b border-gray-700': theme === 'dark', 'bg-amber-100 border-b border-amber-200': theme === 'sepia'}">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/kuran" class="flex items-center gap-2 transition-colors"
                :class="{'text-gray-700': theme === 'light', 'text-gray-300': theme === 'dark', 'text-amber-800': theme === 'sepia'}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Geri
            </a>
            <div class="flex items-center gap-2">
                <button @click="toggleAudio()" class="p-2 rounded-full hover:bg-emerald-100 transition">
                    <svg x-show="!isPlaying" class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <svg x-show="isPlaying" class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                    </svg>
                </button>
                <button @click="isBookmarked = !isBookmarked" class="p-2 rounded-full hover:bg-gold-100 transition">
                    <svg class="w-5 h-5" :class="isBookmarked ? 'text-gold-500 fill-current' : 'text-gray-400'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </button>
                <button @click="isFavorite = !isFavorite" class="p-2 rounded-full hover:bg-red-100 transition">
                    <svg class="w-5 h-5" :class="isFavorite ? 'text-red-500 fill-current' : 'text-gray-400'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
                <button @click="showMenu = !showMenu" class="p-2 rounded-full hover:bg-gray-100 transition relative">
                    <svg class="w-5 h-5" :class="{'text-gray-700': theme === 'light', 'text-gray-300': theme === 'dark', 'text-amber-800': theme === 'sepia'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                    </svg>
                    <!-- Menu Dropdown -->
                    <div x-show="showMenu" @click.outside="showMenu = false"
                        class="absolute right-0 top-12 bg-white rounded-xl shadow-xl p-4 w-56 z-50">
                        <div class="mb-4">
                            <label class="text-sm font-medium text-gray-700 block mb-2">Yazı Boyutu</label>
                            <div class="flex items-center gap-2">
                                <button @click="fontSize = Math.max(14, fontSize - 2)" class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">A-</button>
                                <span class="text-sm text-gray-600 flex-1 text-center" x-text="fontSize + 'px'"></span>
                                <button @click="fontSize = Math.min(32, fontSize + 2)" class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">A+</button>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700 block mb-2">Tema</label>
                            <div class="flex gap-2">
                                <button @click="theme = 'light'" class="w-10 h-10 rounded-lg bg-white border-2 transition"
                                    :class="theme === 'light' ? 'border-emerald-500' : 'border-gray-200'"></button>
                                <button @click="theme = 'dark'" class="w-10 h-10 rounded-lg bg-gray-800 border-2 transition"
                                    :class="theme === 'dark' ? 'border-emerald-500' : 'border-gray-200'"></button>
                                <button @click="theme = 'sepia'" class="w-10 h-10 rounded-lg bg-amber-50 border-2 transition"
                                    :class="theme === 'sepia' ? 'border-emerald-500' : 'border-gray-200'"></button>
                            </div>
                        </div>
                    </div>
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">
        <!-- Surah Info -->
        <div class="text-center py-6">
            <h1 class="text-3xl font-bold mb-1 transition-colors"
                :class="{'text-gray-800': theme === 'light', 'text-white': theme === 'dark', 'text-amber-900': theme === 'sepia'}"
                x-text="surahData.nameAr"></h1>
            <h2 class="text-xl font-semibold transition-colors"
                :class="{'text-emerald-600': theme === 'light', 'text-emerald-400': theme === 'dark', 'text-emerald-700': theme === 'sepia'}"
                x-text="surahData.nameTr + ' Suresi'"></h2>
            <p class="text-sm mt-2 transition-colors"
                :class="{'text-gray-500': theme === 'light', 'text-gray-400': theme === 'dark', 'text-amber-600': theme === 'sepia'}"
                x-text="surahData.verseCount + ' ayet · ' + surahData.revelation"></p>
        </div>

        <!-- Bismillah -->
        <div class="text-center py-4 border-b transition-colors"
            :class="{'border-gray-200': theme === 'light', 'border-gray-700': theme === 'dark', 'border-amber-200': theme === 'sepia'}">
            <p class="text-2xl leading-loose" :style="'font-size:' + fontSize + 'px'"
                :class="{'text-gray-800': theme === 'light', 'text-white': theme === 'dark', 'text-amber-900': theme === 'sepia'}"
                x-text="'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ'"></p>
        </div>

        <!-- Verses -->
        <div class="space-y-6">
            <template x-for="verse in verses" :key="verse.number">
                <div class="rounded-2xl p-4 transition-all duration-300 hover:shadow-md"
                    :class="{'bg-white border border-gray-100': theme === 'light', 'bg-gray-800 border border-gray-700': theme === 'dark', 'bg-white border border-amber-100': theme === 'sepia'}">
                    <!-- Verse Number -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold"
                            :class="{'bg-emerald-100 text-emerald-700': theme === 'light', 'bg-emerald-900 text-emerald-300': theme === 'dark', 'bg-amber-100 text-amber-700': theme === 'sepia'}"
                            x-text="verse.number"></div>
                        <div class="flex items-center gap-1">
                            <button @click="toggleTafsir(verse.number)" class="p-1.5 rounded-lg text-sm transition"
                                :class="{'hover:bg-gray-100 text-gray-500': theme === 'light', 'hover:bg-gray-700 text-gray-400': theme === 'dark', 'hover:bg-amber-100 text-amber-600': theme === 'sepia'}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Arabic Text -->
                    <p class="text-right leading-loose mb-4 font-arabic" :style="'font-size:' + (fontSize + 4) + 'px'"
                        :class="{'text-gray-800': theme === 'light', 'text-white': theme === 'dark', 'text-amber-900': theme === 'sepia'}"
                        x-text="verse.arabic"></p>

                    <!-- Translation -->
                    <p class="text-sm leading-relaxed pl-4 border-l-2 transition-colors"
                        :class="{'border-emerald-300 text-gray-600': theme === 'light', 'border-emerald-600 text-gray-300': theme === 'dark', 'border-amber-300 text-amber-800': theme === 'sepia'}"
                        x-text="verse.translation" :style="'font-size:' + (fontSize - 2) + 'px'"></p>

                    <!-- Tafsir -->
                    <div x-show="expandedVerse === verse.number" x-transition
                        class="mt-4 p-4 rounded-xl text-sm leading-relaxed transition-colors"
                        :class="{'bg-emerald-50 text-gray-700': theme === 'light', 'bg-gray-700 text-gray-300': theme === 'dark', 'bg-amber-100 text-amber-800': theme === 'sepia'}">
                        <p class="font-semibold mb-2">Tefsir:</p>
                        <p x-text="verse.tafsir"></p>
                    </div>
                </div>
            </template>
        </div>
    </main>

    <script>
        function surahPage() {
            return {
                theme: 'light',
                fontSize: 20,
                isPlaying: false,
                isBookmarked: false,
                isFavorite: false,
                showMenu: false,
                expandedVerse: null,
                surahData: {
                    id: 36, nameAr: 'يس', nameTr: 'Yâsin', verseCount: 83, revelation: 'Mekki'
                },
                verses: [
                    { number: 1, arabic: 'يسٓ', translation: 'Yâsin.', tafsir: 'Hz. Muhammed (s.a.v.)\'e Kur\'an\'ın yüceliğini ve kudretini hatırlatmak için Yâsin harfleriyle başlanmış, bu harflerin manasıyla ilgili çeşitli yorumlar yapılmıştır.' },
                    { number: 2, arabic: 'وَالْقُرْءَانِ الْحَكِيمِ', translation: 'Hikmet dolu Kur\'an\'a andolsun ki,', tafsir: 'Kur\'an, sonsuz hikmet ve bilgelikle dolu bir kitaptır. Her hükmü, her kelimesi hikmet ve maslahat içerir.' },
                    { number: 3, arabic: 'إِنَّكَ لَمِنَ الْمُرْسَلِينَ', translation: 'Şüphesiz sen, (elçilerden) bir peygembersin.', tafsir: 'Hz. Muhammed\'in (s.a.v.) peygamberliği tasdik edilmiş, kendisi seçkin elçiler arasında yer almıştır.' },
                    { number: 4, arabic: 'عَلَىٰ صِرَاطٍ مُّسْتَقِيمٍ', translation: 'Dosdoğru bir yol üzerindesin.', tafsir: 'Peygamberimiz (s.a.v.) hidayet ve sırat-ı müstakim üzere gönderilmiştir.' },
                    { number: 5, arabic: 'تَنزِيلَ الْعَزِيزِ الرَّحِيمِ', translation: 'O, aziz ve rahim olan (Allah) tarafından indirilmiştir.', tafsir: 'Kur\'an, kudreti sonsuz ve merhameti geniş olan Allah tarafından indirilmiştir.' },
                    { number: 6, arabic: 'لِتُنذِرَ قَوْمًا مَّا أُنذِرَ آبَاؤُهُمْ فَهُمْ غَافِلُونَ', translation: 'Uyardığın kavme, babaları uyarılmamış (bir topluluk) oldukları için (gönderildin ki) gafiller olmasınlar.', tafsir: 'Hz. Muhammed (s.a.v.), ataları peygamberler tarafından uyarılmamış olan Arap toplumunu uyarmakla görevlendirilmiştir.' },
                    { number: 7, arabic: 'لَقَدْ حَقَّ الْقَوْلُ عَلَىٰ أَكْثَرِهِمْ فَهُمْ لَا يُؤْمِنُونَ', translation: 'Andolsun ki, onlardan çoğunun üzerine söz (azap) hak olmuştur. Onlar iman etmezler.', tafsir: 'İnkâr ve isyan içinde olanların üzerine Allah\'ın azap sözü gerçekleşmiştir.' },
                    { number: 8, arabic: 'إِنَّا جَعَلْنَا فِي أَعْنَاقِهِمْ أَغْلَالًا فَهِيَ إِلَى الْأَذْقَانِ فَهُم مُّقْمَحُونَ', translation: 'Şüphesiz biz, onların boyunlarına demir halkalar geçirdik de çenelerine kadar yükselmiştir. Bundan dolayı başları yukarı kalkamaz haldedirler.', tafsir: 'İman etmeyenlerin gönüllerine ve akıllarına vurulan mühürler, onları hakikatten alıkoymaktadır.' },
                    { number: 9, arabic: 'وَجَعَلْنَا مِن بَيْنِ أَيْدِيهِمْ سَدًّا وَمِنْ خَلْفِهِمْ سَدًّا فَأَغْشَيْنَاهُمْ فَهُمْ لَا يُبْصِرُونَ', translation: 'Onların önlerine bir set, arkalarına da bir set çektik. Onları (haktan habersiz) örttük, artık göremezler.', tafsir: 'Kâfirlerin hakikati görmelerini engelleyen manevi perdeler konulmuştur.' },
                    { number: 10, arabic: 'وَسَوَاءٌ عَلَيْهِمْ أَأَنذَرْتَهُمْ أَمْ لَمْ تُنذِرْهُمْ لَا يُؤْمِنُونَ', translation: 'Onlara uyarırsın da uyarırsan da, onlar için birdir; iman etmezler.', tafsir: 'İnkârcıların kalpleri mühürlenmiş olduğu için uyarılar onlara fayda vermez.' }
                ],

                init() {
                    const savedTheme = localStorage.getItem('quranTheme') || 'light';
                    const savedFontSize = localStorage.getItem('quranFontSize') || 20;
                    this.theme = savedTheme;
                    this.fontSize = parseInt(savedFontSize);
                },

                toggleAudio() {
                    this.isPlaying = !this.isPlaying;
                },

                toggleTafsir(verseNumber) {
                    this.expandedVerse = this.expandedVerse === verseNumber ? null : verseNumber;
                }
            };
        }
    </script>
</div>
