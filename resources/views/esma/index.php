<div x-data="esmaApp()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
                <?php echo __('esma_names'); ?>
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Search Bar -->
        <div class="relative">
            <input type="text" x-model="searchQuery" @input="filterNames()" placeholder="<?php echo __('esma_search_placeholder'); ?>"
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
                    { id: 1, arabic: 'الرَّحْمَن', pronunciation: 'Er-Rahmân', meaning: '<?php echo __("esma_1_meaning"); ?>' },
                    { id: 2, arabic: 'الرَّحِيم', pronunciation: 'Er-Rahîm', meaning: '<?php echo __("esma_2_meaning"); ?>' },
                    { id: 3, arabic: 'الْمَلِك', pronunciation: 'El-Melik', meaning: '<?php echo __("esma_3_meaning"); ?>' },
                    { id: 4, arabic: 'الْقُدُّوس', pronunciation: 'El-Kuddûs', meaning: '<?php echo __("esma_4_meaning"); ?>' },
                    { id: 5, arabic: 'السَّلاَم', pronunciation: 'Es-Selâm', meaning: '<?php echo __("esma_5_meaning"); ?>' },
                    { id: 6, arabic: 'الْمُؤْمِن', pronunciation: 'El-Mü\'min', meaning: '<?php echo __("esma_6_meaning"); ?>' },
                    { id: 7, arabic: 'الْمُهَيْمِن', pronunciation: 'El-Müheymin', meaning: '<?php echo __("esma_7_meaning"); ?>' },
                    { id: 8, arabic: 'الْعَزِيز', pronunciation: 'El-Azîz', meaning: '<?php echo __("esma_8_meaning"); ?>' },
                    { id: 9, arabic: 'الْجَبَّار', pronunciation: 'El-Cebbâr', meaning: '<?php echo __("esma_9_meaning"); ?>' },
                    { id: 10, arabic: 'الْمُتَكَبِّر', pronunciation: 'El-Mütekebbir', meaning: '<?php echo __("esma_10_meaning"); ?>' },
                    { id: 11, arabic: 'الْخَالِق', pronunciation: 'El-Hâlik', meaning: '<?php echo __("esma_11_meaning"); ?>' },
                    { id: 12, arabic: 'الْبَارِئ', pronunciation: 'El-Bârî', meaning: '<?php echo __("esma_12_meaning"); ?>' },
                    { id: 13, arabic: 'الْمُصَوِّر', pronunciation: 'El-Musavvir', meaning: '<?php echo __("esma_13_meaning"); ?>' },
                    { id: 14, arabic: 'الْغَفَّار', pronunciation: 'El-Gaffâr', meaning: '<?php echo __("esma_14_meaning"); ?>' },
                    { id: 15, arabic: 'الْقَهَّار', pronunciation: 'El-Kahhâr', meaning: '<?php echo __("esma_15_meaning"); ?>' },
                    { id: 16, arabic: 'الْوَهَّاب', pronunciation: 'El-Vehhâb', meaning: '<?php echo __("esma_16_meaning"); ?>' },
                    { id: 17, arabic: 'الرَّزَّاق', pronunciation: 'Er-Rezzâk', meaning: '<?php echo __("esma_17_meaning"); ?>' },
                    { id: 18, arabic: 'الْفَتَّاح', pronunciation: 'El-Fettâh', meaning: '<?php echo __("esma_18_meaning"); ?>' },
                    { id: 19, arabic: 'الْعَلِيم', pronunciation: 'El-Alîm', meaning: '<?php echo __("esma_19_meaning"); ?>' },
                    { id: 20, arabic: 'الْقَابِض', pronunciation: 'El-Kâbid', meaning: '<?php echo __("esma_20_meaning"); ?>' },
                    { id: 21, arabic: 'الْبَاسِط', pronunciation: 'El-Bâsıt', meaning: '<?php echo __("esma_21_meaning"); ?>' },
                    { id: 22, arabic: 'الْخَافِض', pronunciation: 'El-Hâfid', meaning: '<?php echo __("esma_22_meaning"); ?>' },
                    { id: 23, arabic: 'الرَّافِع', pronunciation: 'Er-Râfi\'', meaning: '<?php echo __("esma_23_meaning"); ?>' },
                    { id: 24, arabic: 'الْمُعِزّ', pronunciation: 'El-Mu\'izz', meaning: '<?php echo __("esma_24_meaning"); ?>' },
                    { id: 25, arabic: 'الْمُذِلّ', pronunciation: 'El-Müzill', meaning: '<?php echo __("esma_25_meaning"); ?>' },
                    { id: 26, arabic: 'السَّمِيع', pronunciation: 'Es-Semî\'', meaning: '<?php echo __("esma_26_meaning"); ?>' },
                    { id: 27, arabic: 'الْبَصِير', pronunciation: 'El-Basîr', meaning: '<?php echo __("esma_27_meaning"); ?>' },
                    { id: 28, arabic: 'الْحَكَم', pronunciation: 'El-Hakem', meaning: '<?php echo __("esma_28_meaning"); ?>' },
                    { id: 29, arabic: 'الْعَدْل', pronunciation: 'El-Adl', meaning: '<?php echo __("esma_29_meaning"); ?>' },
                    { id: 30, arabic: 'اللَّطِيف', pronunciation: 'El-Latîf', meaning: '<?php echo __("esma_30_meaning"); ?>' },
                    { id: 31, arabic: 'الْخَبِير', pronunciation: 'El-Habîr', meaning: '<?php echo __("esma_31_meaning"); ?>' },
                    { id: 32, arabic: 'الْحَلِيم', pronunciation: 'El-Halîm', meaning: '<?php echo __("esma_32_meaning"); ?>' },
                    { id: 33, arabic: 'الْعَظِيم', pronunciation: 'El-Azîm', meaning: '<?php echo __("esma_33_meaning"); ?>' },
                    { id: 34, arabic: 'الْغَفُور', pronunciation: 'El-Gafûr', meaning: '<?php echo __("esma_34_meaning"); ?>' },
                    { id: 35, arabic: 'الشَّكُور', pronunciation: 'Eş-Şekûr', meaning: '<?php echo __("esma_35_meaning"); ?>' },
                    { id: 36, arabic: 'الْعَلِيّ', pronunciation: 'El-Aliyy', meaning: '<?php echo __("esma_36_meaning"); ?>' },
                    { id: 37, arabic: 'الْكَبِير', pronunciation: 'El-Kebîr', meaning: '<?php echo __("esma_37_meaning"); ?>' },
                    { id: 38, arabic: 'الْحَفِيظ', pronunciation: 'El-Hafîz', meaning: '<?php echo __("esma_38_meaning"); ?>' },
                    { id: 39, arabic: 'الْمُقِيت', pronunciation: 'El-Mukît', meaning: '<?php echo __("esma_39_meaning"); ?>' },
                    { id: 40, arabic: 'الْحَسِيب', pronunciation: 'El-Hasîb', meaning: '<?php echo __("esma_40_meaning"); ?>' },
                    { id: 41, arabic: 'الْجَلِيل', pronunciation: 'El-Celîl', meaning: '<?php echo __("esma_41_meaning"); ?>' },
                    { id: 42, arabic: 'الْكَرِيم', pronunciation: 'El-Kerîm', meaning: '<?php echo __("esma_42_meaning"); ?>' },
                    { id: 43, arabic: 'الرَّقِيب', pronunciation: 'Er-Rakîb', meaning: '<?php echo __("esma_43_meaning"); ?>' },
                    { id: 44, arabic: 'الْمُجِيب', pronunciation: 'El-Mücîb', meaning: '<?php echo __("esma_44_meaning"); ?>' },
                    { id: 45, arabic: 'الْوَاسِع', pronunciation: 'El-Vâsi\'', meaning: '<?php echo __("esma_45_meaning"); ?>' },
                    { id: 46, arabic: 'الْحَكِيم', pronunciation: 'El-Hakîm', meaning: '<?php echo __("esma_46_meaning"); ?>' },
                    { id: 47, arabic: 'الْوَدُود', pronunciation: 'El-Vedûd', meaning: '<?php echo __("esma_47_meaning"); ?>' },
                    { id: 48, arabic: 'الْمَجِيد', pronunciation: 'El-Mecîd', meaning: '<?php echo __("esma_48_meaning"); ?>' },
                    { id: 49, arabic: 'الْبَاعِث', pronunciation: 'El-Bâis', meaning: '<?php echo __("esma_49_meaning"); ?>' },
                    { id: 50, arabic: 'الشَّهِيد', pronunciation: 'Eş-Şehîd', meaning: '<?php echo __("esma_50_meaning"); ?>' },
                    { id: 51, arabic: 'الْحَقّ', pronunciation: 'El-Haqq', meaning: '<?php echo __("esma_51_meaning"); ?>' },
                    { id: 52, arabic: 'الْوَكِيل', pronunciation: 'El-Vekîl', meaning: '<?php echo __("esma_52_meaning"); ?>' },
                    { id: 53, arabic: 'الْقَوِيّ', pronunciation: 'El-Kaviyy', meaning: '<?php echo __("esma_53_meaning"); ?>' },
                    { id: 54, arabic: 'الْمَتِين', pronunciation: 'El-Metîn', meaning: '<?php echo __("esma_54_meaning"); ?>' },
                    { id: 55, arabic: 'الْوَلِيّ', pronunciation: 'El-Veliyy', meaning: '<?php echo __("esma_55_meaning"); ?>' },
                    { id: 56, arabic: 'الْحَمِيد', pronunciation: 'El-Hamîd', meaning: '<?php echo __("esma_56_meaning"); ?>' },
                    { id: 57, arabic: 'الْمُحْصِي', pronunciation: 'El-Muhsî', meaning: '<?php echo __("esma_57_meaning"); ?>' },
                    { id: 58, arabic: 'الْمُبْدِئ', pronunciation: 'El-Mübdî', meaning: '<?php echo __("esma_58_meaning"); ?>' },
                    { id: 59, arabic: 'الْمُعِيد', pronunciation: 'El-Muîd', meaning: '<?php echo __("esma_59_meaning"); ?>' },
                    { id: 60, arabic: 'الْمُحْيِي', pronunciation: 'El-Muhyî', meaning: '<?php echo __("esma_60_meaning"); ?>' },
                    { id: 61, arabic: 'الْمُمِيت', pronunciation: 'El-Mümit', meaning: '<?php echo __("esma_61_meaning"); ?>' },
                    { id: 62, arabic: 'الْحَيّ', pronunciation: 'El-Hayy', meaning: '<?php echo __("esma_62_meaning"); ?>' },
                    { id: 63, arabic: 'الْقَيُّوم', pronunciation: 'El-Kayyûm', meaning: '<?php echo __("esma_63_meaning"); ?>' },
                    { id: 64, arabic: 'الْوَاجِد', pronunciation: 'El-Vâcid', meaning: '<?php echo __("esma_64_meaning"); ?>' },
                    { id: 65, arabic: 'الْمَاجِد', pronunciation: 'El-Mâcid', meaning: '<?php echo __("esma_65_meaning"); ?>' },
                    { id: 66, arabic: 'الْواحِد', pronunciation: 'El-Vâhid', meaning: '<?php echo __("esma_66_meaning"); ?>' },
                    { id: 67, arabic: 'الأَحَد', pronunciation: 'El-Ehad', meaning: '<?php echo __("esma_67_meaning"); ?>' },
                    { id: 68, arabic: 'الصَّمَد', pronunciation: 'Es-Samad', meaning: '<?php echo __("esma_68_meaning"); ?>' },
                    { id: 69, arabic: 'الْقَادِر', pronunciation: 'El-Kâdir', meaning: '<?php echo __("esma_69_meaning"); ?>' },
                    { id: 70, arabic: 'الْمُقْتَدِر', pronunciation: 'El-Muktedir', meaning: '<?php echo __("esma_70_meaning"); ?>' },
                    { id: 71, arabic: 'الْمُقَدِّم', pronunciation: 'El-Mukaddim', meaning: '<?php echo __("esma_71_meaning"); ?>' },
                    { id: 72, arabic: 'الْمُؤَخِّر', pronunciation: 'El-Muahhir', meaning: '<?php echo __("esma_72_meaning"); ?>' },
                    { id: 73, arabic: 'الأوَّل', pronunciation: 'El-Evvəl', meaning: '<?php echo __("esma_73_meaning"); ?>' },
                    { id: 74, arabic: 'الآخِر', pronunciation: 'El-Âhir', meaning: '<?php echo __("esma_74_meaning"); ?>' },
                    { id: 75, arabic: 'الظَّاهِر', pronunciation: 'Ez-Zâhir', meaning: '<?php echo __("esma_75_meaning"); ?>' },
                    { id: 76, arabic: 'الْبَاطِن', pronunciation: 'El-Bâtın', meaning: '<?php echo __("esma_76_meaning"); ?>' },
                    { id: 77, arabic: 'الْوَالِي', pronunciation: 'El-Vâlî', meaning: '<?php echo __("esma_77_meaning"); ?>' },
                    { id: 78, arabic: 'الْمُتَعَالِي', pronunciation: 'El-Müte\'âlî', meaning: '<?php echo __("esma_78_meaning"); ?>' },
                    { id: 79, arabic: 'الْبَرّ', pronunciation: 'El-Berr', meaning: '<?php echo __("esma_79_meaning"); ?>' },
                    { id: 80, arabic: 'التَّوَّاب', pronunciation: 'Et-Tevvâb', meaning: '<?php echo __("esma_80_meaning"); ?>' },
                    { id: 81, arabic: 'الْمُنْتَقِم', pronunciation: 'El-Müntekim', meaning: '<?php echo __("esma_81_meaning"); ?>' },
                    { id: 82, arabic: 'الْعَفُوّ', pronunciation: 'El-Affûv', meaning: '<?php echo __("esma_82_meaning"); ?>' },
                    { id: 83, arabic: 'الرَّؤُوف', pronunciation: 'Er-Raûf', meaning: '<?php echo __("esma_83_meaning"); ?>' },
                    { id: 84, arabic: 'مَالِكُ الْمُلْك', pronunciation: 'Mâlikü\'l-Mülk', meaning: '<?php echo __("esma_84_meaning"); ?>' },
                    { id: 85, arabic: 'ذُو الْجَلاَلِ وَالإِكْرَام', pronunciation: 'Zü\'l-Celâli ve\'l-İkrâm', meaning: '<?php echo __("esma_85_meaning"); ?>' },
                    { id: 86, arabic: 'الْمُقْسِط', pronunciation: 'El-Muksıt', meaning: '<?php echo __("esma_86_meaning"); ?>' },
                    { id: 87, arabic: 'الْجَامِع', pronunciation: 'El-Câmi\'', meaning: '<?php echo __("esma_87_meaning"); ?>' },
                    { id: 88, arabic: 'الْغَنِيّ', pronunciation: 'El-Ganiyy', meaning: '<?php echo __("esma_88_meaning"); ?>' },
                    { id: 89, arabic: 'الْمُغْنِي', pronunciation: 'El-Muğnî', meaning: '<?php echo __("esma_89_meaning"); ?>' },
                    { id: 90, arabic: 'اَلْمَانِع', pronunciation: 'El-Mâni\'', meaning: '<?php echo __("esma_90_meaning"); ?>' },
                    { id: 91, arabic: 'الضَّارّ', pronunciation: 'Ez-Zarr', meaning: '<?php echo __("esma_91_meaning"); ?>' },
                    { id: 92, arabic: 'النَّافِع', pronunciation: 'En-Nâfi\'', meaning: '<?php echo __("esma_92_meaning"); ?>' },
                    { id: 93, arabic: 'النُّور', pronunciation: 'En-Nûr', meaning: '<?php echo __("esma_93_meaning"); ?>' },
                    { id: 94, arabic: 'الْهَادِي', pronunciation: 'El-Hâdî', meaning: '<?php echo __("esma_94_meaning"); ?>' },
                    { id: 95, arabic: 'الْبَدِيع', pronunciation: 'El-Badî\'', meaning: '<?php echo __("esma_95_meaning"); ?>' },
                    { id: 96, arabic: 'اَلْبَاقِي', pronunciation: 'El-Bâkî', meaning: '<?php echo __("esma_96_meaning"); ?>' },
                    { id: 97, arabic: 'الْوَارِث', pronunciation: 'El-Vâris', meaning: '<?php echo __("esma_97_meaning"); ?>' },
                    { id: 98, arabic: 'الرَّشِيد', pronunciation: 'Er-Şeyd', meaning: '<?php echo __("esma_98_meaning"); ?>' },
                    { id: 99, arabic: 'الصَّبُور', pronunciation: 'Es-Sabûr', meaning: '<?php echo __("esma_99_meaning"); ?>' }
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
