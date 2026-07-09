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

        <!-- Search Bar -->
        <div class="relative">
            <input type="text" x-model="searchQuery" @input="filterContent()" placeholder="Sure, cüz veya sayfa ara..."
                class="w-full px-4 py-3 pl-12 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none shadow-sm transition">
            <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        <!-- Continue Reading Card -->
        <div x-show="lastRead" class="bg-gradient-to-r from-gold-100 to-gold-50 border border-gold-200 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gold-500 rounded-xl flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gold-700 font-medium">Kaldığın Yerden Devam Et</p>
                        <p class="text-gold-900 font-bold" x-text="lastRead?.surahName + ' - Ayet ' + lastRead?.verseNumber"></p>
                        <p class="text-xs text-gold-600" x-text="'Cüz ' + lastRead?.juz + ', Sayfa ' + lastRead?.page"></p>
                    </div>
                </div>
                <a :href="'/kuran/sure/' + lastRead?.surahId" class="bg-gold-500 text-white px-4 py-2 rounded-xl hover:bg-gold-600 transition font-medium text-sm">
                    Devam Et
                </a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="flex border-b border-gray-200">
                <button @click="activeTab = 'surahs'"
                    class="flex-1 py-3 text-center font-medium transition"
                    :class="activeTab === 'surahs' ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-gray-500 hover:text-gray-700'">
                    Sureler
                </button>
                <button @click="activeTab = 'juz'"
                    class="flex-1 py-3 text-center font-medium transition"
                    :class="activeTab === 'juz' ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-gray-500 hover:text-gray-700'">
                    Cüzler
                </button>
                <button @click="activeTab = 'pages'"
                    class="flex-1 py-3 text-center font-medium transition"
                    :class="activeTab === 'pages' ? 'text-emerald-600 border-b-2 border-emerald-600' : 'text-gray-500 hover:text-gray-700'">
                    Sayfalar
                </button>
            </div>

            <!-- Surahs Tab -->
            <div x-show="activeTab === 'surahs'" class="divide-y divide-gray-100 max-h-[60vh] overflow-y-auto">
                <template x-for="surah in filteredSurahs" :key="surah.id">
                    <a :href="'/kuran/sure/' + surah.id" class="flex items-center gap-4 p-4 hover:bg-emerald-50 transition">
                        <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center font-bold text-sm relative">
                            <span x-text="surah.id"></span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-800" x-text="surah.nameAr"></span>
                                <span class="text-gray-600" x-text="surah.nameTr"></span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <span x-text="surah.verseCount + ' ayet'"></span>
                                <span>·</span>
                                <span class="px-2 py-0.5 rounded-full text-xs"
                                    :class="surah.revelation === 'Mekki' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'"
                                    x-text="surah.revelation"></span>
                            </div>
                        </div>
                        <div class="text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                </template>
            </div>

            <!-- Juz Tab -->
            <div x-show="activeTab === 'juz'" class="grid grid-cols-2 gap-3 p-4 max-h-[60vh] overflow-y-auto">
                <template x-for="juz in filteredJuz" :key="juz.id">
                    <a :href="'/kuran/cuz/' + juz.id"
                        class="bg-gray-50 hover:bg-emerald-50 rounded-xl p-4 text-center transition border border-gray-100">
                        <div class="text-2xl font-bold text-emerald-600 mb-1" x-text="juz.id"></div>
                        <div class="text-sm font-medium text-gray-700" x-text="juz.name"></div>
                        <div class="text-xs text-gray-500 mt-1" x-text="juz.surahRange"></div>
                    </a>
                </template>
            </div>

            <!-- Pages Tab -->
            <div x-show="activeTab === 'pages'" class="grid grid-cols-3 gap-2 p-4 max-h-[60vh] overflow-y-auto">
                <template x-for="page in filteredPages" :key="page">
                    <a :href="'/kuran/sayfa/' + page"
                        class="bg-gray-50 hover:bg-emerald-50 rounded-xl py-3 text-center transition border border-gray-100 font-medium text-gray-700"
                        x-text="'Sayfa ' + page">
                    </a>
                </template>
            </div>
        </div>
    </main>

    <script>
        function quranApp() {
            return {
                searchQuery: '',
                activeTab: 'surahs',
                lastRead: { surahId: 36, surahName: 'Yasin', verseNumber: 12, juz: 22, page: 440 },
                surahs: [
                    { id: 1, nameAr: 'الفاتحة', nameTr: 'Fatiha', verseCount: 7, revelation: 'Mekki' },
                    { id: 2, nameAr: 'البقرة', nameTr: 'Bakara', verseCount: 286, revelation: 'Medeni' },
                    { id: 3, nameAr: 'آل عمران', nameTr: 'Âl-i İmrân', verseCount: 200, revelation: 'Medeni' },
                    { id: 4, nameAr: 'النساء', nameTr: 'Nisâ', verseCount: 176, revelation: 'Medeni' },
                    { id: 5, nameAr: 'المائدة', nameTr: 'Mâide', verseCount: 120, revelation: 'Medeni' },
                    { id: 6, nameAr: 'الأنعام', nameTr: 'En'âm', verseCount: 165, revelation: 'Mekki' },
                    { id: 7, nameAr: 'الأعراف', nameTr: 'A'râf', verseCount: 206, revelation: 'Mekki' },
                    { id: 8, nameAr: 'الأنفال', nameTr: 'Enfâl', verseCount: 75, revelation: 'Medeni' },
                    { id: 9, nameAr: 'التوبة', nameTr: 'Tevbe', verseCount: 129, revelation: 'Medeni' },
                    { id: 10, nameAr: 'يونس', nameTr: 'Yûnus', verseCount: 109, revelation: 'Mekki' },
                    { id: 11, nameAr: 'هود', nameTr: 'Hûd', verseCount: 123, revelation: 'Mekki' },
                    { id: 12, nameAr: 'يوسف', nameTr: 'Yûsuf', verseCount: 111, revelation: 'Mekki' },
                    { id: 13, nameAr: 'الرعد', nameTr: 'Ra'd', verseCount: 43, revelation: 'Medeni' },
                    { id: 14, nameAr: 'إبراهيم', nameTr: 'İbrahim', verseCount: 52, revelation: 'Mekki' },
                    { id: 15, nameAr: 'الحجر', nameTr: 'Hicr', verseCount: 99, revelation: 'Mekki' },
                    { id: 16, nameAr: 'النحل', nameTr: 'Nahl', verseCount: 128, revelation: 'Mekki' },
                    { id: 17, nameAr: 'الإسراء', nameTr: 'İsrâ', verseCount: 111, revelation: 'Mekki' },
                    { id: 18, nameAr: 'الكهف', nameTr: 'Kehf', verseCount: 110, revelation: 'Mekki' },
                    { id: 19, nameAr: 'مريم', nameTr: 'Meryem', verseCount: 98, revelation: 'Mekki' },
                    { id: 20, nameAr: 'طه', nameTr: 'Tâhâ', verseCount: 135, revelation: 'Mekki' },
                    { id: 21, nameAr: 'الأنبياء', nameTr: 'Enbiyâ', verseCount: 112, revelation: 'Mekki' },
                    { id: 22, nameAr: 'الحج', nameTr: 'Hac', verseCount: 78, revelation: 'Medeni' },
                    { id: 23, nameAr: 'المؤمنون', nameTr: 'Mü'minûn', verseCount: 118, revelation: 'Mekki' },
                    { id: 24, nameAr: 'النور', nameTr: 'Nûr', verseCount: 64, revelation: 'Medeni' },
                    { id: 25, nameAr: 'الفرقان', nameTr: 'Furkân', verseCount: 77, revelation: 'Mekki' },
                    { id: 26, nameAr: 'الشعراء', nameTr: 'Şuarâ', verseCount: 227, revelation: 'Mekki' },
                    { id: 27, nameAr: 'النمل', nameTr: 'Neml', verseCount: 93, revelation: 'Mekki' },
                    { id: 28, nameAr: 'القصص', nameTr: 'Kasas', verseCount: 88, revelation: 'Mekki' },
                    { id: 29, nameAr: 'العنكبوت', nameTr: 'Ankebût', verseCount: 69, revelation: 'Mekki' },
                    { id: 30, nameAr: 'الروم', nameTr: 'Rûm', verseCount: 60, revelation: 'Mekki' },
                    { id: 31, nameAr: 'لقمان', nameTr: 'Lokmân', verseCount: 34, revelation: 'Mekki' },
                    { id: 32, nameAr: 'السجدة', nameTr: 'Secde', verseCount: 30, revelation: 'Mekki' },
                    { id: 33, nameAr: 'الأحزاب', nameTr: 'Ahzâb', verseCount: 73, revelation: 'Medeni' },
                    { id: 34, nameAr: 'سبأ', nameTr: 'Sebe', verseCount: 54, revelation: 'Mekki' },
                    { id: 35, nameAr: 'فاطر', nameTr: 'Fâtır', verseCount: 45, revelation: 'Mekki' },
                    { id: 36, nameAr: 'يس', nameTr: 'Yâsin', verseCount: 83, revelation: 'Mekki' },
                    { id: 37, nameAr: 'الصافات', nameTr: 'Sâffât', verseCount: 182, revelation: 'Mekki' },
                    { id: 38, nameAr: 'ص', nameTr: 'Sâd', verseCount: 88, revelation: 'Mekki' },
                    { id: 39, nameAr: 'الزمر', nameTr: 'Zümer', verseCount: 75, revelation: 'Mekki' },
                    { id: 40, nameAr: 'غافر', nameTr: 'Gâfir', verseCount: 85, revelation: 'Mekki' },
                    { id: 41, nameAr: 'فصلت', nameTr: 'Fussılet', verseCount: 54, revelation: 'Mekki' },
                    { id: 42, nameAr: 'الشورى', nameTr: 'Şûrâ', verseCount: 53, revelation: 'Mekki' },
                    { id: 43, nameAr: 'الزخرف', nameTr: 'Zuhruf', verseCount: 89, revelation: 'Mekki' },
                    { id: 44, nameAr: 'الدخان', nameTr: 'Duhân', verseCount: 59, revelation: 'Mekki' },
                    { id: 45, nameAr: 'الجاثية', nameTr: 'Câsiye', verseCount: 37, revelation: 'Mekki' },
                    { id: 46, nameAr: 'الأحقاف', nameTr: 'Ahkâf', verseCount: 35, revelation: 'Mekki' },
                    { id: 47, nameAr: 'محمد', nameTr: 'Muhammed', verseCount: 38, revelation: 'Medeni' },
                    { id: 48, nameAr: 'الفتح', nameTr: 'Fetih', verseCount: 29, revelation: 'Medeni' },
                    { id: 49, nameAr: 'الحجرات', nameTr: 'Hucurât', verseCount: 18, revelation: 'Medeni' },
                    { id: 50, nameAr: 'ق', nameTr: 'Kâf', verseCount: 45, revelation: 'Mekki' },
                    { id: 51, nameAr: 'الذاريات', nameTr: 'Zâriyât', verseCount: 60, revelation: 'Mekki' },
                    { id: 52, nameAr: 'الطور', nameTr: 'Tûr', verseCount: 49, revelation: 'Mekki' },
                    { id: 53, nameAr: 'النجم', nameTr: 'Necm', verseCount: 62, revelation: 'Mekki' },
                    { id: 54, nameAr: 'القمر', nameTr: 'Kamer', verseCount: 55, revelation: 'Mekki' },
                    { id: 55, nameAr: 'الرحمن', nameTr: 'Rahmân', verseCount: 78, revelation: 'Medeni' },
                    { id: 56, nameAr: 'الواقعة', nameTr: 'Vâkıa', verseCount: 96, revelation: 'Mekki' },
                    { id: 57, nameAr: 'الحديد', nameTr: 'Hadîd', verseCount: 29, revelation: 'Medeni' },
                    { id: 58, nameAr: 'المجادلة', nameTr: 'Mücâdele', verseCount: 22, revelation: 'Medeni' },
                    { id: 59, nameAr: 'الحشر', nameTr: 'Haşr', verseCount: 24, revelation: 'Medeni' },
                    { id: 60, nameAr: 'الممتحنة', nameTr: 'Mümtehine', verseCount: 13, revelation: 'Medeni' },
                    { id: 61, nameAr: 'الصف', nameTr: 'Saff', verseCount: 14, revelation: 'Medeni' },
                    { id: 62, nameAr: 'الجمعة', nameTr: 'Cuma', verseCount: 11, revelation: 'Medeni' },
                    { id: 63, nameAr: 'المنافقون', nameTr: 'Münafikûn', verseCount: 11, revelation: 'Medeni' },
                    { id: 64, nameAr: 'التغابن', nameTr: 'Tegabün', verseCount: 18, revelation: 'Medeni' },
                    { id: 65, nameAr: 'الطلاق', nameTr: 'Talâk', verseCount: 12, revelation: 'Medeni' },
                    { id: 66, nameAr: 'التحريم', nameTr: 'Tahrîm', verseCount: 12, revelation: 'Medeni' },
                    { id: 67, nameAr: 'الملك', nameTr: 'Mülk', verseCount: 30, revelation: 'Mekki' },
                    { id: 68, nameAr: 'القلم', nameTr: 'Kalem', verseCount: 52, revelation: 'Mekki' },
                    { id: 69, nameAr: 'الحاقة', nameTr: 'Hâkka', verseCount: 52, revelation: 'Mekki' },
                    { id: 70, nameAr: 'المعارج', nameTr: 'Me'âric', verseCount: 44, revelation: 'Mekki' },
                    { id: 71, nameAr: 'نوح', nameTr: 'Nûh', verseCount: 28, revelation: 'Mekki' },
                    { id: 72, nameAr: 'الجن', nameTr: 'Cinn', verseCount: 28, revelation: 'Mekki' },
                    { id: 73, nameAr: 'المزمل', nameTr: 'Müzzemmil', verseCount: 20, revelation: 'Mekki' },
                    { id: 74, nameAr: 'المدثر', nameTr: 'Müddessir', verseCount: 56, revelation: 'Mekki' },
                    { id: 75, nameAr: 'القيامة', nameTr: 'Kıyâme', verseCount: 40, revelation: 'Mekki' },
                    { id: 76, nameAr: 'الإنسان', nameTr: 'İnsân', verseCount: 31, revelation: 'Medeni' },
                    { id: 77, nameAr: 'المرسلات', nameTr: 'Mürselât', verseCount: 50, revelation: 'Mekki' },
                    { id: 78, nameAr: 'النبأ', nameTr: 'Nebe', verseCount: 40, revelation: 'Mekki' },
                    { id: 79, nameAr: 'النازعات', nameTr: 'Nâzi'ât', verseCount: 46, revelation: 'Mekki' },
                    { id: 80, nameAr: 'عبس', nameTr: 'Abese', verseCount: 42, revelation: 'Mekki' },
                    { id: 81, nameAr: 'التكوير', nameTr: 'Tekvîr', verseCount: 29, revelation: 'Mekki' },
                    { id: 82, nameAr: 'الانفطار', nameTr: 'İnfitâr', verseCount: 19, revelation: 'Mekki' },
                    { id: 83, nameAr: 'المطففين', nameTr: 'Mü'teffifîn', verseCount: 36, revelation: 'Mekki' },
                    { id: 84, nameAr: 'الانشقاق', nameTr: 'İnşikâk', verseCount: 25, revelation: 'Mekki' },
                    { id: 85, nameAr: 'البروج', nameTr: 'Bürûc', verseCount: 22, revelation: 'Mekki' },
                    { id: 86, nameAr: 'الطارق', nameTr: 'Târık', verseCount: 17, revelation: 'Mekki' },
                    { id: 87, nameAr: 'الأعلى', nameTr: 'A'lâ', verseCount: 19, revelation: 'Mekki' },
                    { id: 88, nameAr: 'الغاشية', nameTr: 'Gâşiye', verseCount: 26, revelation: 'Mekki' },
                    { id: 89, nameAr: 'الفجر', nameTr: 'Fecr', verseCount: 30, revelation: 'Mekki' },
                    { id: 90, nameAr: 'البلد', nameTr: 'Belâd', verseCount: 20, revelation: 'Mekki' },
                    { id: 91, nameAr: 'الشمس', nameTr: 'Şems', verseCount: 15, revelation: 'Mekki' },
                    { id: 92, nameAr: 'الليل', nameTr: 'Leyl', verseCount: 21, revelation: 'Mekki' },
                    { id: 93, nameAr: 'الضحى', nameTr: 'Duha', verseCount: 11, revelation: 'Mekki' },
                    { id: 94, nameAr: 'الشرح', nameTr: 'İnşirâh', verseCount: 8, revelation: 'Mekki' },
                    { id: 95, nameAr: 'التين', nameTr: 'Tîn', verseCount: 8, revelation: 'Mekki' },
                    { id: 96, nameAr: 'العلق', nameTr: 'Alak', verseCount: 19, revelation: 'Mekki' },
                    { id: 97, nameAr: 'القدر', nameTr: 'Kadir', verseCount: 5, revelation: 'Mekki' },
                    { id: 98, nameAr: 'البينة', nameTr: 'Beyyine', verseCount: 8, revelation: 'Medeni' },
                    { id: 99, nameAr: 'الزلزلة', nameTr: 'Zilzâl', verseCount: 8, revelation: 'Medeni' },
                    { id: 100, nameAr: 'العاديات', nameTr: 'Âdiyât', verseCount: 11, revelation: 'Mekki' },
                    { id: 101, nameAr: 'القارعة', nameTr: 'Kâria', verseCount: 11, revelation: 'Mekki' },
                    { id: 102, nameAr: 'التكاثر', nameTr: 'Tekâsür', verseCount: 8, revelation: 'Mekki' },
                    { id: 103, nameAr: 'العصر', nameTr: 'Asr', verseCount: 3, revelation: 'Mekki' },
                    { id: 104, nameAr: 'الهمزة', nameTr: 'Hümeze', verseCount: 9, revelation: 'Mekki' },
                    { id: 105, nameAr: 'الفيل', nameTr: 'Fîl', verseCount: 5, revelation: 'Mekki' },
                    { id: 106, nameAr: 'قريش', nameTr: 'Kureyş', verseCount: 4, revelation: 'Mekki' },
                    { id: 107, nameAr: 'الماعون', nameTr: 'Mâûn', verseCount: 7, revelation: 'Mekki' },
                    { id: 108, nameAr: 'الكوثر', nameTr: 'Kevser', verseCount: 3, revelation: 'Mekki' },
                    { id: 109, nameAr: 'الكافرون', nameTr: 'Kâfirûn', verseCount: 6, revelation: 'Mekki' },
                    { id: 110, nameAr: 'النصر', nameTr: 'Nasr', verseCount: 3, revelation: 'Medeni' },
                    { id: 111, nameAr: 'المسد', nameTr: 'Tebbet', verseCount: 5, revelation: 'Mekki' },
                    { id: 112, nameAr: 'الإخلاص', nameTr: 'İhlâs', verseCount: 4, revelation: 'Mekki' },
                    { id: 113, nameAr: 'الفلق', nameTr: 'Felak', verseCount: 5, revelation: 'Mekki' },
                    { id: 114, nameAr: 'الناس', nameTr: 'Nâs', verseCount: 6, revelation: 'Mekki' }
                ],
                juz: [
                    { id: 1, name: 'Cüz 1', surahRange: 'Fatiha - Bakara 141' },
                    { id: 2, name: 'Cüz 2', surahRange: 'Bakara 142 - 252' },
                    { id: 3, name: 'Cüz 3', surahRange: 'Bakara 253 - Âl-i İmrân 92' },
                    { id: 4, name: 'Cüz 4', surahRange: 'Âl-i İmrân 93 - Nisâ 23' },
                    { id: 5, name: 'Cüz 5', surahRange: 'Nisâ 24 - 147' },
                    { id: 6, name: 'Cüz 6', surahRange: 'Nisâ 148 - Mâide 81' },
                    { id: 7, name: 'Cüz 7', surahRange: 'Mâide 82 - En\'am 110' },
                    { id: 8, name: 'Cüz 8', surahRange: 'En\'am 111 - A\'râf 87' },
                    { id: 9, name: 'Cüz 9', surahRange: 'A\'râf 88 - Enfâl 40' },
                    { id: 10, name: 'Cüz 10', surahRange: 'Enfâl 41 - Tevbe 92' },
                    { id: 11, name: 'Cüz 11', surahRange: 'Tevbe 93 - Hûd 5' },
                    { id: 12, name: 'Cüz 12', surahRange: 'Hûd 6 - Yûsuf 52' },
                    { id: 13, name: 'Cüz 13', surahRange: 'Yûsuf 53 - İbrahim 52' },
                    { id: 14, name: 'Cüz 14', surahRange: 'Hicr 1 - Nahl 128' },
                    { id: 15, name: 'Cüz 15', surahRange: 'İsrâ 1 - Kehf 74' },
                    { id: 16, name: 'Cüz 16', surahRange: 'Kehf 75 - Tâhâ 135' },
                    { id: 17, name: 'Cüz 17', surahRange: 'Enbiyâ 1 - Hac 78' },
                    { id: 18, name: 'Cüz 18', surahRange: 'Mü\'minûn 1 - Furkân 20' },
                    { id: 19, name: 'Cüz 19', surahRange: 'Furkân 21 - Nûr 20' },
                    { id: 20, name: 'Cüz 20', surahRange: 'Furkân 21 - Sâd 88' },
                    { id: 21, name: 'Cüz 21', surahRange: 'Zümer 1 - Fussılet 46' },
                    { id: 22, name: 'Cüz 22', surahRange: 'Fussılet 47 - Züher 54' },
                    { id: 23, name: 'Cüz 23', surahRange: 'Züher 55 - Furkân 20' },
                    { id: 24, name: 'Cüz 24', surahRange: 'Nûr 61 - Furkân 20' },
                    { id: 25, name: 'Cüz 25', surahRange: 'Furkân 21 - Zümer 31' },
                    { id: 26, name: 'Cüz 26', surahRange: 'Zümer 32 - Hac 78' },
                    { id: 27, name: 'Cüz 27', surahRange: 'Mü\'minûn 1 - Sebe 22' },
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
