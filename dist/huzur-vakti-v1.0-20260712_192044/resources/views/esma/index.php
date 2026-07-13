<div x-data="esmaApp()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
                Esmaül Hüsna
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Search Bar -->
        <div class="relative">
            <input type="text" x-model="searchQuery" @input="filterNames()" placeholder="İsim veya anlam ara..."
                class="w-full px-4 py-3 pl-12 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none shadow-sm transition">
            <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        <!-- Names Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            <template x-for="name in filteredNames" :key="name.id">
                <a :href="'/esma/' + name.id"
                    class="bg-white rounded-2xl shadow-md p-4 text-center hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-emerald-200 group cursor-pointer">
                    <div class="text-2xl font-bold text-emerald-700 group-hover:text-emerald-600 mb-2 font-arabic" x-text="name.arabic"></div>
                    <div class="text-sm font-medium text-gray-700 mb-1" x-text="name.pronunciation"></div>
                    <div class="text-xs text-gray-500" x-text="name.meaning"></div>
                </a>
            </template>
        </div>
    </main>

    <script>
        function esmaApp() {
            return {
                searchQuery: '',
                names: [
                    { id: 1, arabic: 'الرَّحْمَن', pronunciation: 'Er-Rahmân', meaning: 'Pek Esirgeyen' },
                    { id: 2, arabic: 'الرَّحِيم', pronunciation: 'Er-Rahîm', meaning: 'Pek Merhamet Eden' },
                    { id: 3, arabic: 'الْمَلِك', pronunciation: 'El-Melik', meaning: 'Mülkün Sahibi' },
                    { id: 4, arabic: 'الْقُدُّوس', pronunciation: 'El-Kuddûs', meaning: 'Mukaddes, Her türlü eksiklikten uzak' },
                    { id: 5, arabic: 'السَّلاَم', pronunciation: 'Es-Selâm', meaning: 'Barış ve kurtuluş veren' },
                    { id: 6, arabic: 'الْمُؤْمِن', pronunciation: 'El-Mü\'min', meaning: 'Güven veren, iman nuru veren' },
                    { id: 7, arabic: 'الْمُهَيْمِن', pronunciation: 'El-Müheymin', meaning: 'Her şeyin üzerinde koruyucu ve gözetleyici' },
                    { id: 8, arabic: 'الْعَزِيز', pronunciation: 'El-Azîz', meaning: 'Aziz, izzet sahibi, mutlak güç sahibi' },
                    { id: 9, arabic: 'الْجَبَّار', pronunciation: 'El-Cebbâr', meaning: 'Baskın, zorba, kırık kalpleri tamir eden' },
                    { id: 10, arabic: 'الْمُتَكَبِّر', pronunciation: 'El-Mütekebbir', meaning: 'Büyüklük ve ululuk sahibi' },
                    { id: 11, arabic: 'الْخَالِق', pronunciation: 'El-Hâlik', meaning: 'Yaratan, yoktan var eden' },
                    { id: 12, arabic: 'الْبَارِئ', pronunciation: 'El-Bârî', meaning: 'Yaratan, bedenleri yaratan' },
                    { id: 13, arabic: 'الْمُصَوِّر', pronunciation: 'El-Musavvir', meaning: 'Şekil veren, suretleri yaratan' },
                    { id: 14, arabic: 'الْغَفَّار', pronunciation: 'El-Gaffâr', meaning: 'Çok bağışlayan, günahları örten' },
                    { id: 15, arabic: 'الْقَهَّار', pronunciation: 'El-Kahhâr', meaning: 'Her şeyi yok edici kudret sahibi' },
                    { id: 16, arabic: 'الْوَهَّاب', pronunciation: 'El-Vehhâb', meaning: 'Her şeyi cömertçe veren' },
                    { id: 17, arabic: 'الرَّزَّاق', pronunciation: 'Er-Rezzâk', meaning: 'Rızık veren' },
                    { id: 18, arabic: 'الْفَتَّاح', pronunciation: 'El-Fettâh', meaning: 'Açan, iman ve hidayet kapısı açan' },
                    { id: 19, arabic: 'الْعَلِيم', pronunciation: 'El-Alîm', meaning: 'Bilgi sahibi, her şeyi bilen' },
                    { id: 20, arabic: 'الْقَابِض', pronunciation: 'El-Kâbid', meaning: 'Sıkı tutan, ruhları alan' },
                    { id: 21, arabic: 'الْبَاسِط', pronunciation: 'El-Bâsıt', meaning: 'Genişleten, rızık ve merhamet saçan' },
                    { id: 22, arabic: 'الْخَافِض', pronunciation: 'El-Hâfid', meaning: 'Alçaltan, kibirliyi alçaltan' },
                    { id: 23, arabic: 'الرَّافِع', pronunciation: 'Er-Râfi\'', meaning: 'Yücelten, makamı yükselten' },
                    { id: 24, arabic: 'الْمُعِزّ', pronunciation: 'El-Mu\'izz', meaning: 'İzzet veren, şeref veren' },
                    { id: 25, arabic: 'الْمُذِلّ', pronunciation: 'El-Müzill', meaning: 'Alçaltan, zelil eden' },
                    { id: 26, arabic: 'السَّمِيع', pronunciation: 'Es-Semî\'', meaning: 'Her şeyi işiten' },
                    { id: 27, arabic: 'الْبَصِير', pronunciation: 'El-Basîr', meaning: 'Her şeyi gören' },
                    { id: 28, arabic: 'الْحَكَم', pronunciation: 'El-Hakem', meaning: 'Hüküm sahibi, en iyi yargılayıcı' },
                    { id: 29, arabic: 'الْعَدْل', pronunciation: 'El-Adl', meaning: 'Adil, her şeyi hak ettiği gibi yapan' },
                    { id: 30, arabic: 'اللَّطِيف', pronunciation: 'El-Latîf', meaning: 'İnce düşünen, lütfu çok olan' },
                    { id: 31, arabic: 'الْخَبِير', pronunciation: 'El-Habîr', meaning: 'Her şeyden haberdar' },
                    { id: 32, arabic: 'الْحَلِيم', pronunciation: 'El-Halîm', meaning: 'Yavaş muamele eden, acele etmeyen' },
                    { id: 33, arabic: 'الْعَظِيم', pronunciation: 'El-Azîm', meaning: 'Büyük, muazzam' },
                    { id: 34, arabic: 'الْغَفُور', pronunciation: 'El-Gafûr', meaning: 'Çok bağışlayan' },
                    { id: 35, arabic: 'الشَّكُور', pronunciation: 'Eş-Şekûr', meaning: 'Şükreden, nimetin karşılığını fazlasıyla veren' },
                    { id: 36, arabic: 'الْعَلِيّ', pronunciation: 'El-Aliyy', meaning: 'Yüce, pek yücelik sahibi' },
                    { id: 37, arabic: 'الْكَبِير', pronunciation: 'El-Kebîr', meaning: 'Büyük, en büyük' },
                    { id: 38, arabic: 'الْحَفِيظ', pronunciation: 'El-Hafîz', meaning: 'Koruyan, her şeyi koruma altında tutan' },
                    { id: 39, arabic: 'الْمُقِيت', pronunciation: 'El-Mukît', meaning: 'Rızık veren, besleyen' },
                    { id: 40, arabic: 'الْحَسِيب', pronunciation: 'El-Hasîb', meaning: 'Hesap günü sahibi' },
                    { id: 41, arabic: 'الْجَلِيل', pronunciation: 'El-Celîl', meaning: 'Büyük, şanı yüce' },
                    { id: 42, arabic: 'الْكَرِيم', pronunciation: 'El-Kerîm', meaning: 'Cömert, ikramı çok olan' },
                    { id: 43, arabic: 'الرَّقِيب', pronunciation: 'Er-Rakîb', meaning: 'Her şeyi gözeten, koruyan' },
                    { id: 44, arabic: 'الْمُجِيب', pronunciation: 'El-Mücîb', meaning: 'Dualara cevap veren' },
                    { id: 45, arabic: 'الْوَاسِع', pronunciation: 'El-Vâsi\'', meaning: 'Her şeyi kuşatan genişlik sahibi' },
                    { id: 46, arabic: 'الْحَكِيم', pronunciation: 'El-Hakîm', meaning: 'Hikmet sahibi, her şeyi yerli yerince yaratan' },
                    { id: 47, arabic: 'الْوَدُود', pronunciation: 'El-Vedûd', meaning: 'Sevgili, çok sevilen, seven' },
                    { id: 48, arabic: 'الْمَجِيد', pronunciation: 'El-Mecîd', meaning: 'Şanı yüce, izzetli' },
                    { id: 49, arabic: 'الْبَاعِث', pronunciation: 'El-Bâis', meaning: 'Dirilten, öldükten sonra dirilten' },
                    { id: 50, arabic: 'الشَّهِيد', pronunciation: 'Eş-Şehîd', meaning: 'Şehitlerin serveri, her şeye şahitlik eden' },
                    { id: 51, arabic: 'الْحَقّ', pronunciation: 'El-Haqq', meaning: 'Gerçek, hak' },
                    { id: 52, arabic: 'الْوَكِيل', pronunciation: 'El-Vekîl', meaning: 'Vekil, her işin ehli' },
                    { id: 53, arabic: 'الْقَوِيّ', pronunciation: 'El-Kaviyy', meaning: 'Kuvvet sahibi' },
                    { id: 54, arabic: 'الْمَتِين', pronunciation: 'El-Metîn', meaning: 'Pek güçlü, sağlam' },
                    { id: 55, arabic: 'الْوَلِيّ', pronunciation: 'El-Veliyy', meaning: 'Dost, koruyucu' },
                    { id: 56, arabic: 'الْحَمِيد', pronunciation: 'El-Hamîd', meaning: 'Övülmeye layık' },
                    { id: 57, arabic: 'الْمُحْصِي', pronunciation: 'El-Muhsî', meaning: 'Her şeyi sayan, bilen' },
                    { id: 58, arabic: 'الْمُبْدِئ', pronunciation: 'El-Mübdî', meaning: 'İlk defa yaratan' },
                    { id: 59, arabic: 'الْمُعِيد', pronunciation: 'El-Muîd', meaning: 'Geri döndüren, tekrar yaratan' },
                    { id: 60, arabic: 'الْمُحْيِي', pronunciation: 'El-Muhyî', meaning: 'Dirilten, hayat veren' },
                    { id: 61, arabic: 'الْمُمِيت', pronunciation: 'El-Mümit', meaning: 'Öldüren' },
                    { id: 62, arabic: 'الْحَيّ', pronunciation: 'El-Hayy', meaning: 'Diri, ebedi yaşayan' },
                    { id: 63, arabic: 'الْقَيُّوم', pronunciation: 'El-Kayyûm', meaning: 'Kendi kendine var olan, her şeyi ayakta tutan' },
                    { id: 64, arabic: 'الْوَاجِد', pronunciation: 'El-Vâcid', meaning: 'Her şeyi bulan, hiçbir şeye muhtaç olmayan' },
                    { id: 65, arabic: 'الْمَاجِد', pronunciation: 'El-Mâcid', meaning: 'Şanı yüce, izzetli' },
                    { id: 66, arabic: 'الْواحِد', pronunciation: 'El-Vâhid', meaning: 'Bir, tek, eşsiz' },
                    { id: 67, arabic: 'الأَحَد', pronunciation: 'El-Ehad', meaning: 'Bir, tek, hiçbir şeye benzemeyen' },
                    { id: 68, arabic: 'الصَّمَد', pronunciation: 'Es-Samad', meaning: 'Bütün ihtiyaçlardan müstağni, ebedi' },
                    { id: 69, arabic: 'الْقَادِر', pronunciation: 'El-Kâdir', meaning: 'Kudret sahibi, her şeye güç yetiren' },
                    { id: 70, arabic: 'الْمُقْتَدِر', pronunciation: 'El-Muktedir', meaning: 'Pek kudret sahibi' },
                    { id: 71, arabic: 'الْمُقَدِّم', pronunciation: 'El-Mukaddim', meaning: 'Öne alan, öne geçiren' },
                    { id: 72, arabic: 'الْمُؤَخِّر', pronunciation: 'El-Muahhir', meaning: 'Geride bırakan, geri atan' },
                    { id: 73, arabic: 'الأوَّل', pronunciation: 'El-Evvəl', meaning: 'İlk, başlangıcı olmayan' },
                    { id: 74, arabic: 'الآخِر', pronunciation: 'El-Âhir', meaning: 'Son, sonu olmayan' },
                    { id: 75, arabic: 'الظَّاهِر', pronunciation: 'Ez-Zâhir', meaning: 'Açık, görünür olan' },
                    { id: 76, arabic: 'الْبَاطِن', pronunciation: 'El-Bâtın', meaning: 'Gizli, görünmeyen' },
                    { id: 77, arabic: 'الْوَالِي', pronunciation: 'El-Vâlî', meaning: 'Yöneten, idare eden' },
                    { id: 78, arabic: 'الْمُتَعَالِي', pronunciation: 'El-Müte\'âlî', meaning: 'Yüce, pek yüce' },
                    { id: 79, arabic: 'الْبَرّ', pronunciation: 'El-Berr', meaning: 'İyilik eden, ihsanı çok olan' },
                    { id: 80, arabic: 'التَّوَّاب', pronunciation: 'Et-Tevvâb', meaning: 'Tövbeleri çok kabul eden' },
                    { id: 81, arabic: 'الْمُنْتَقِم', pronunciation: 'El-Müntekim', meaning: 'İntikam alan' },
                    { id: 82, arabic: 'الْعَفُوّ', pronunciation: 'El-Affûv', meaning: 'Affeden, bağışlayan' },
                    { id: 83, arabic: 'الرَّؤُوف', pronunciation: 'Er-Raûf', meaning: 'Şefkatli, merhameti bol' },
                    { id: 84, arabic: 'مَالِكُ الْمُلْك', pronunciation: 'Mâlikü\'l-Mülk', meaning: 'Mülkün sahibi' },
                    { id: 85, arabic: 'ذُو الْجَلاَلِ وَالإِكْرَام', pronunciation: 'Zü\'l-Celâli ve\'l-İkrâm', meaning: 'Büyüklük ve ikram sahibi' },
                    { id: 86, arabic: 'الْمُقْسِط', pronunciation: 'El-Muksıt', meaning: 'Adil, denge koyan' },
                    { id: 87, arabic: 'الْجَامِع', pronunciation: 'El-Câmi\'', meaning: 'Toplayan, bir araya getiren' },
                    { id: 88, arabic: 'الْغَنِيّ', pronunciation: 'El-Ganiyy', meaning: 'Zengin, hiçbir şeye muhtaç olmayan' },
                    { id: 89, arabic: 'الْمُغْنِي', pronunciation: 'El-Muğnî', meaning: 'Zengin eden, ihtiyaçları gideren' },
                    { id: 90, arabic: 'اَلْمَانِع', pronunciation: 'El-Mâni\'', meaning: 'Engelleyen, veren veya vermeyen' },
                    { id: 91, arabic: 'الضَّارّ', pronunciation: 'Ez-Zarr', meaning: 'Zarar veren' },
                    { id: 92, arabic: 'النَّافِع', pronunciation: 'En-Nâfi\'', meaning: 'Fayda veren' },
                    { id: 93, arabic: 'النُّور', pronunciation: 'En-Nûr', meaning: 'Nur, aydınlık' },
                    { id: 94, arabic: 'الْهَادِي', pronunciation: 'El-Hâdî', meaning: 'Hidayet veren, yol gösteren' },
                    { id: 95, arabic: 'الْبَدِيع', pronunciation: 'El-Badî\'', meaning: 'Emsalsiz yaratan, yaratmada eşsiz' },
                    { id: 96, arabic: 'اَلْبَاقِي', pronunciation: 'El-Bâkî', meaning: 'Ebedi, sonsuz, kalıcı' },
                    { id: 97, arabic: 'الْوَارِث', pronunciation: 'El-Vâris', meaning: 'Varis, her şeyin mirasçısı' },
                    { id: 98, arabic: 'الرَّشِيد', pronunciation: 'Er-Şeyd', meaning: 'Doğruya ileten, hidayet sahibi' },
                    { id: 99, arabic: 'الصَّبُور', pronunciation: 'Es-Sabûr', meaning: 'Sabırlı, çok sabreden' }
                ],

                get filteredNames() {
                    if (!this.searchQuery) return this.names;
                    const q = this.searchQuery.toLowerCase();
                    return this.names.filter(n =>
                        n.pronunciation.toLowerCase().includes(q) ||
                        n.meaning.toLowerCase().includes(q) ||
                        n.arabic.includes(q)
                    );
                },

                filterNames() {}
            };
        }
    </script>
</div>
