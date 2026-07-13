<div x-data="quranApp()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Kur'an-ı Kerim
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <div class="relative">
            <input type="text" x-model="searchQuery" @input="filterContent()" placeholder="Sure, cüz veya sayfa ara..."
                class="w-full px-4 py-3 pl-12 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none shadow-sm transition">
            <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        <div x-show="lastRead" class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-amber-700 font-medium">Kaldığın Yerden Devam Et</p>
                        <p class="text-amber-900 font-bold" x-text="lastRead?.surahName + ' - Ayet ' + lastRead?.verseNumber"></p>
                        <p class="text-xs text-amber-600" x-text="'Cüz ' + lastRead?.juz + ', Sayfa ' + lastRead?.page"></p>
                    </div>
                </div>
                <a :href="'/kuran/sure/' + lastRead?.surahId" class="bg-amber-500 text-white px-4 py-2 rounded-xl hover:bg-amber-600 transition font-medium text-sm">
                    Devam Et
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="flex border-b border-gray-200">
                <button @click="activeTab = 'surahs'" class="flex-1 py-3 text-center font-medium transition" :class="activeTab === 'surahs' ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-gray-500 hover:text-gray-700'">Sureler</button>
                <button @click="activeTab = 'juz'" class="flex-1 py-3 text-center font-medium transition" :class="activeTab === 'juz' ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-gray-500 hover:text-gray-700'">Cüzler</button>
                <button @click="activeTab = 'pages'" class="flex-1 py-3 text-center font-medium transition" :class="activeTab === 'pages' ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-gray-500 hover:text-gray-700'">Sayfalar</button>
            </div>

            <div x-show="activeTab === 'surahs'" class="divide-y divide-gray-100 max-h-[60vh] overflow-y-auto">
                <template x-for="surah in filteredSurahs" :key="surah.id">
                    <a :href="'/kuran/sure/' + surah.id" class="flex items-center gap-4 p-4 hover:bg-emerald-50 transition">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm relative"
                            :class="(readStatus[surah.id] || 0) >= surah.verseCount ? 'bg-emerald-500 text-white' : 'bg-emerald-100 text-emerald-700'">
                            <span x-text="surah.id"></span>
                            <svg x-show="(readStatus[surah.id] || 0) >= surah.verseCount" class="absolute -top-1 -right-1 w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-800" x-text="surah.nameAr"></span>
                                <span class="text-gray-600" x-text="surah.nameTr"></span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <span x-text="surah.verseCount + ' ayet'"></span>
                                <span>&middot;</span>
                                <span class="px-2 py-0.5 rounded-full text-xs" :class="surah.revelation === 'Mekki' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'" x-text="surah.revelation"></span>
                                <template x-if="(readStatus[surah.id] || 0) > 0">
                                    <span class="text-emerald-600 font-medium" x-text="'(' + (readStatus[surah.id] || 0) + '/' + surah.verseCount + ')'"></span>
                                </template>
                            </div>
                            <template x-if="(readStatus[surah.id] || 0) > 0 && (readStatus[surah.id] || 0) < surah.verseCount">
                                <div class="mt-1 w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-300" :style="'width:' + Math.round((readStatus[surah.id] || 0) / surah.verseCount * 100) + '%'"></div>
                                </div>
                            </template>
                        </div>
                        <div class="text-emerald-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></div>
                    </a>
                </template>
            </div>

            <div x-show="activeTab === 'juz'" class="grid grid-cols-2 gap-3 p-4 max-h-[60vh] overflow-y-auto">
                <template x-for="juz in filteredJuz" :key="juz.id">
                    <a :href="'/kuran/cuz/' + juz.id" class="bg-gray-50 hover:bg-emerald-50 rounded-xl p-4 text-center transition border border-gray-100">
                        <div class="text-2xl font-bold text-emerald-600 mb-1" x-text="juz.id"></div>
                        <div class="text-xs text-gray-500" x-text="juz.surahRange"></div>
                    </a>
                </template>
            </div>

            <div x-show="activeTab === 'pages'" class="grid grid-cols-3 gap-2 p-4 max-h-[60vh] overflow-y-auto">
                <template x-for="page in filteredPages" :key="page">
                    <a :href="'/kuran/sayfa/' + page" class="bg-gray-50 hover:bg-emerald-50 rounded-xl py-3 text-center transition border border-gray-100 text-sm font-medium text-gray-700" x-text="page"></a>
                </template>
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
                    { id: 1, name: 'Cüz 1', surahRange: 'Fatiha - Bakara 141' },
                    { id: 2, name: 'Cüz 2', surahRange: 'Bakara 142 - 252' },
                    { id: 3, name: 'Cüz 3', surahRange: 'Bakara 253 - Âl-i İmrân 92' },
                    { id: 4, name: 'Cüz 4', surahRange: 'Âl-i İmrân 93 - Nisâ 23' },
                    { id: 5, name: 'Cüz 5', surahRange: 'Nisâ 24 - 147' },
                    { id: 6, name: 'Cüz 6', surahRange: 'Nisâ 148 - Mâide 81' },
                    { id: 7, name: 'Cüz 7', surahRange: 'Mâide 82 - En\u2019âm 110' },
                    { id: 8, name: 'Cüz 8', surahRange: 'En\u2019âm 111 - A\u2019râf 87' },
                    { id: 9, name: 'Cüz 9', surahRange: 'A\u2019râf 88 - Enfâl 40' },
                    { id: 10, name: 'Cüz 10', surahRange: 'Enfâl 41 - Tevbe 92' },
                    { id: 11, name: 'Cüz 11', surahRange: 'Tevbe 93 - Hûd 5' },
                    { id: 12, name: 'Cüz 12', surahRange: 'Hûd 6 - Yûsuf 52' },
                    { id: 13, name: 'Cüz 13', surahRange: 'Yûsuf 53 - İbrahim 52' },
                    { id: 14, name: 'Cüz 14', surahRange: 'Hicr 1 - Nahl 128' },
                    { id: 15, name: 'Cüz 15', surahRange: 'İsrâ 1 - Kehf 74' },
                    { id: 16, name: 'Cüz 16', surahRange: 'Kehf 75 - Tâhâ 135' },
                    { id: 17, name: 'Cüz 17', surahRange: 'Enbiyâ 1 - Hac 78' },
                    { id: 18, name: 'Cüz 18', surahRange: 'Mü\u2019minûn 1 - Furkân 20' },
                    { id: 19, name: 'Cüz 19', surahRange: 'Furkân 21 - Nûr 20' },
                    { id: 20, name: 'Cüz 20', surahRange: 'Furkân 21 - Sâd 88' },
                    { id: 21, name: 'Cüz 21', surahRange: 'Zümer 1 - Fussılet 46' },
                    { id: 22, name: 'Cüz 22', surahRange: 'Fussılet 47 - Zuher 54' },
                    { id: 23, name: 'Cüz 23', surahRange: 'Zuher 55 - Furkân 20' },
                    { id: 24, name: 'Cüz 24', surahRange: 'Nûr 61 - Furkân 20' },
                    { id: 25, name: 'Cüz 25', surahRange: 'Furkân 21 - Zümer 31' },
                    { id: 26, name: 'Cüz 26', surahRange: 'Zümer 32 - Hac 78' },
                    { id: 27, name: 'Cüz 27', surahRange: 'Mü\u2019minûn 1 - Sebe 22' },
                    { id: 28, name: 'Cüz 28', surahRange: 'Sebe 23 - Fâtır 45' },
                    { id: 29, name: 'Cüz 29', surahRange: 'Yâsin 21 - Zâriyât 30' },
                    { id: 30, name: 'Cüz 30', surahRange: 'Nâs 1 - Nâs 6' }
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
                    const q = this.searchQuery.toLowerCase().replace('sayfa ', '');
                    return this.pages.filter(p => String(p).includes(q));
                },

                filterContent() {}
            };
        }
    </script>
</div>