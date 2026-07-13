<?php

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

$db = \App\Core\Database::getInstance();

echo "╔══════════════════════════════════════════╗\n";
echo "║   HUZUR VAKTİ - Veri Yükleme Scripti    ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

$now = date('Y-m-d H:i:s');

// =============================================
// ESMAÜL HÜSNA
// =============================================
echo ">> Esmaül Hüsna verileri yükleniyor (99 isim)...\n";

$esmalar = [
    [1, 'الرَّحْمَٰنُ', 'Er-Rahmân', 'Sonsuz merhamet sahibi', 'Bütün mahlukata eşit derecede merhamet eden, her canlıyı besleyip büyüten Allah\'tur.', 'Fâtiha, 1:3'],
    [2, 'الرَّحِيمُ', 'Er-Rahîm', 'Sonsuz esirgeyen', 'Müminlere ahirette sonsuz merhamet ve esirgemeyle muamele eden Allah\'tur.', 'Âl-i İmrân, 3:56'],
    [3, 'الْمَلِكُ', 'El-Melik', 'Mülkün sahibi', 'Bütün evrenin ve her şeyin mutlak sahibi ve hakimidir.', 'Fâtiha, 1:4'],
    [4, 'الْقُدُّوسُ', 'El-Kuddûs', 'Sonsuz mukaddes', 'Her türlü noksanlıktan ve eksiklikten uzak, tam temiz ve mukaddes olan.', 'Haşr, 59:23'],
    [5, 'السَّلَامُ', 'Es-Selâm', 'Barış ve selamet kaynağı', 'Kullarını her türlü tehlikeden koruyan, güven ve huzur veren.', 'Haşr, 59:23'],
    [6, 'الْمُؤْمِنُ', 'El-Mü\'min', 'Güven veren', 'Kullarının kalplerine iman ve huzur veren, onları her türlü korkudan koruyan.', 'Mü\'minûn, 23:116'],
    [7, 'الْمُهَيْمِنُ', 'El-Müheymin', 'Koruyucu ve gözetici', 'Bütün varlıkların üzerine nazar eden, her şeyi koruyup gözetleyen.', 'Haşr, 59:23'],
    [8, 'الْعَزِيزُ', 'El-Azîz', 'Yenilmez güç sahibi', 'Bütün mahlukatı yaratan, her şeye kudretiyle hakim olan mutlak güç sahibi.', 'Bakara, 2:209'],
    [9, 'الْجَبَّارُ', 'El-Cebbâr', 'Zorba ve ıslah edici', 'Bütün evreni yaratan, bozulanları düzelten, kahredici kudret sahibi.', 'Haşr, 59:23'],
    [10, 'الْمُتَكَبِّرُ', 'El-Mütekebbir', 'Kibri ve ulviyet sahibi', 'Her şeyden yüce olan, büyüklenenlerin kibirlerini kıran.', 'Haşr, 59:23'],
    [11, 'الْخَالِقُ', 'El-Hâlik', 'Yaratıcı', 'Bütün varları yoktan var eden, her şeyi yaratan.', 'Haşr, 59:24'],
    [12, 'الْبَارِئُ', 'El-Bâri\'', 'Var eden', 'Yaratmayı sürdüren, cansız maddeden canlıları var eden.', 'Haşr, 59:24'],
    [13, 'الْمُصَوِّرُ', 'El-Musavvir', 'Biçimlendirici', 'Her şeye şekil ve suret veren.', 'Haşr, 59:24'],
    [14, 'الْغَفَّارُ', 'El-Gaffâr', 'Çok bağışlayıcı', 'Günahları çok bağışlayan, tövbe edenleri affeden.', 'Nûh, 71:10'],
    [15, 'الْقَهَّارُ', 'El-Kahhâr', 'Kahredici', 'Bütün mahlukatı kahreden, dileyip yapabilen.', 'Zümer, 39:37'],
    [16, 'الْوَهَّابُ', 'El-Vehhâb', 'Bolca veren', 'İhsan ve cömertliği sonsuz olan, hiçbir karşılık beklemeden veren.', 'Sâd, 38:9'],
    [17, 'الرَّزَّاقُ', 'Er-Rezzâq', 'Rızık verici', 'Bütün canlıların rızık ve ihtiyaçlarını karşılayan.', 'Zâriyât, 51:58'],
    [18, 'الْفَتَّاحُ', 'El-Fettâh', 'Açıcı', 'Kalpleri açan, kapalı kapıları açan, hidayet veren.', 'Mücâdile, 58:11'],
    [19, 'الْعَلِيمُ', 'El-Alîm', 'Bilgili', 'Her şeyi en ince detayına kadar bilen.', 'Bakara, 2:29'],
    [20, 'الْقَابِضُ', 'El-Kâbid', 'Sıkıcı', 'Göğüsleri daraltan, kalpleri sıkılaştıran.', 'Yâsîn, 36:83'],
    [21, 'الْبَاسِطُ', 'El-Bâsit', 'Genişletici', 'Genişlik veren, rızıkları genişleten.', 'Yâsîn, 36:83'],
    [22, 'الْخَافِضُ', 'El-Hâfid', 'Alçaltıcı', 'Kibirlileri alçaltan, münafıkları hor ve hakir kılan.', 'Yâsîn, 36:83'],
    [23, 'الرَّافِعُ', 'Er-Râfi\'', 'Yükseltici', 'İman edenleri yücelten, makam ve mevki veren.', 'Vâkıa, 56:3'],
    [24, 'الْمُعِزُّ', 'El-Muizz', 'Şeref veren', 'Dilediğine şeref ve izzet veren.', 'Al-i İmrân, 3:26'],
    [25, 'الْمُذِلُّ', 'El-Müzil', 'Alçaltıcı', 'Kibirli ve zulmedenleri zelil kılan.', 'Al-i İmrân, 3:26'],
    [26, 'السَّمِيعُ', 'Es-Semî\'', 'İşitici', 'Her şeyi işiten, duasını işiten.', 'Bakara, 2:181'],
    [27, 'الْبَصِيرُ', 'El-Basîr', 'Gören', 'Her şeyi gören, iç yüzleri bilen.', 'Nisâ, 4:58'],
    [28, 'الْحَكَمُ', 'El-Hakem', 'Hakim yargıç', 'Adaletle hüküm veren, her işte hikmet sahibi.', 'Hac, 22:57'],
    [29, 'الْعَدْلُ', 'El-Adl', 'Müthiş adalet sahibi', 'Bütün işlerde adaletli olan, zulme yer vermeyen.', 'Nahl, 16:76'],
    [30, 'اللَّطِيفُ', 'El-Latîf', 'İnce düşünceli', 'Her şeyin en ince detayına kadar bilen, lütuf ve ihsanı bol olan.', 'En\'âm, 6:103'],
    [31, 'الْخَبِيرُ', 'El-Habîr', 'Haberdar olan', 'Her şeyden haberdar olan, iç yüzleri bilen.', 'Mâide, 5:89'],
    [32, 'الْحَلِيمُ', 'El-Halîm', 'Yavaş olan', 'Kusurlara karşı sabırlı olan, acele etmeyen.', 'Bakara, 2:235'],
    [33, 'الْعَظِيمُ', 'El-Azîm', 'Ulu', 'Büyük ve yüce olan, her türlü eksiklikten uzak.', 'Bakara, 2:255'],
    [34, 'الْغَفُورُ', 'El-Gafûr', 'Çok bağışlayan', 'Tövbe edenlerin günahlarını çok bağışlayan.', 'Nûh, 71:10'],
    [35, 'الشَّكُورُ', 'Eş-Şekûr', 'Şükreden', 'Kullarının en küçük amellerini bile mükafatlandıran.', 'Fâtır, 35:30'],
    [36, 'الْعَلِيُّ', 'El-Aliyy', 'Yüce', 'Bütün mahlukattan yüce olan, her şeyden haberdar olan.', 'Nisâ, 4:34'],
    [37, 'الْكَبِيرُ', 'El-Kebîr', 'Büyük', 'Her şeyden büyük olan, büyüklüğü sınırsız olan.', 'Mücâdile, 58:21'],
    [38, 'الْحَفِيظُ', 'El-Hafîz', 'Koruyucu', 'Kullarını her türlü kötülükten koruyan.', 'Hûd, 11:57'],
    [39, 'الْمُقِيتُ', 'El-Mukît', 'Besleyici', 'Her varlığın beslenmesini sağlayan.', 'Nisâ, 4:85'],
    [40, 'الْحَسِيبُ', 'El-Hasîb', 'Yeterli olan', 'Kullarının her türlü ihtiyacını karşılayan, hesap gören.', 'Nisâ, 4:6'],
    [41, 'الْجَلِيلُ', 'El-Celîl', 'Azamet ve kibri olan', 'Bütün mahlukatın üzerinde yüce olan, yücelik ve azamet sahibi.', 'Yâsîn, 36:83'],
    [42, 'الْكَرِيمُ', 'El-Kerîm', 'Cömert ve yüce', 'Cömertliği ve keremi sınırsız olan.', 'En\'âm, 6:44'],
    [43, 'الرَّقِيبُ', 'Er-Rakîb', 'Gözeticisi', 'Her şeyi gözetleyen, kulun her amelini takip eden.', 'Nisâ, 4:1'],
    [44, 'الْمُجِيبُ', 'El-Mücîb', 'Dua edene cevap veren', 'Kullarının dualarına icabet eden.', 'Naml, 27:62'],
    [45, 'الْوَاسِعُ', 'El-Vâsi\'', 'Geniş olan', 'Rahmeti ve ilmi sonsuz genişlikte olan.', 'Bakara, 2:268'],
    [46, 'الْحَكِيمُ', 'El-Hakîm', 'Hikmet sahibi', 'Yarattığı her şeyi hikmetle yaratan.', 'Bakara, 2:129'],
    [47, 'الْوَدُودُ', 'El-Vedûd', 'Sevgi dolu', 'Kullarını seven, sevmeyi ve sevilmeyi seven.', 'Bakara, 2:143'],
    [48, 'الْمَجِيدُ', 'El-Mecîd', 'Şerefli ve yüce', 'Azamet, cömertlik ve izzet sahibi.', 'Hûd, 11:73'],
    [49, 'الْبَاعِثُ', 'El-Bâis', 'Dirilten', 'Öldükten sonra dirilten.', 'Mü\'min, 40:11'],
    [50, 'الشَّهِيدُ', 'Eş-Şehîd', 'Şahit olan', 'Her şeyin şahidi olan, kulun her ameline şahitlik eden.', 'Nisâ, 4:6'],
    [51, 'الْحَقُّ', 'El-Haqq', 'Gerçek olan', 'Her şeyi yoktan var eden, gerçeğin kendisi olan.', 'Nûr, 24:25'],
    [52, 'الْوَكِيلُ', 'El-Vekîl', 'Vekil olan', 'Her işin intizamını sağlayan, kendisine tevekkel olunan.', 'Âl-i İmrân, 3:173'],
    [53, 'الْقَوِيُّ', 'El-Kaviyy', 'Güçlü olan', 'Mutlak güç sahibi, her şeye kadir olan.', 'Bakara, 2:201'],
    [54, 'الْمَتِينُ', 'El-Metîn', 'Kuvvetli olan', 'Bütün işlerde metin ve güçlü olan.', 'Hûd, 11:66'],
    [55, 'الْوَلِيُّ', 'El-Velîyy', 'Dost ve yardımcı', 'Müminlerin dostu ve yardımcısı.', 'Şûrâ, 42:28'],
    [56, 'الْحَمِيدُ', 'El-Hamîd', 'Övülen', 'Övgüye layık olan, her şeyin hamdini alan.', 'Fatır, 35:34'],
    [57, 'الْمُحْصِي', 'El-Muhsî', 'Sayıcı', 'Her şeyi sayıp dökücü, her şeyin sayısını bilen.', 'Mücâdile, 58:10'],
    [58, 'الْمُبْدِئُ', 'El-Mübdî\'', 'İlk yaratan', 'İlk olarak yaratan.', 'En\'âm, 6:101'],
    [59, 'الْمُعِيدُ', 'El-Muîd', 'Geri döndüren', 'Öldükten sonra tekrar dirilten, yaratmayı tekrar eden.', 'En\'âm, 6:101'],
    [60, 'الْمُحْيِي', 'El-Muhyî', 'Diriltici', 'Ölülere hayat veren, kalpleri imanla dirilten.', 'A\'râf, 7:158'],
    [61, 'الْمُمِيتُ', 'El-Mümit', 'Öldüren', 'Dilediğine ölüm veren.', 'A\'râf, 7:158'],
    [62, 'الْحَيُّ', 'El-Hayy', 'Daima diri olan', 'Baki ve daima diri olan, hiçbir surette ölmeyen.', 'Bakara, 2:255'],
    [63, 'الْقَيُّومُ', 'El-Kayyûm', 'Kâim olan', 'Kendi kendine var olan, her şeyi ayakta tutan.', 'Bakara, 2:255'],
    [64, 'الْوَاجِدُ', 'El-Vâcid', 'Bulucu', 'Her şeyi bulan, hiçbir şey O\'na kaybolmayan.', 'Kehf, 18:58'],
    [65, 'الْمَاجِدُ', 'El-Mâcid', 'Şerefli olan', 'Her işinde yücelik ve şeref sahibi.', 'Hûd, 11:73'],
    [66, 'الْوَاحِدُ', 'El-Vâhid', 'Bir olan', 'Eşi ve benzeri olmayan, tek olan.', 'Nisâ, 4:171'],
    [67, 'الصَّمَدُ', 'Es-Samed', 'Ebedi olan', 'Her şeyin O\'na muhtaç olduğu, kimsenin O\'na muhtaç olmadığı.', 'İhlas, 112:2'],
    [68, 'الْقَادِرُ', 'El-Kâdir', 'Kadir olan', 'Her şeye gücü yeten.', 'Bakara, 2:20'],
    [69, 'الْمُقْتَدِرُ', 'El-Muktedir', 'Kudretli olan', 'Her işe gücü yeten, dileme ve kudret sahibi.', 'Kehf, 18:45'],
    [70, 'الْمُقَدِّمُ', 'El-Mukaddim', 'Öne alan', 'Dilediğini öne alan.', 'Mü\'min, 40:15'],
    [71, 'الْمُؤَخِّرُ', 'El-Muahhir', 'Geride bırakan', 'Dilediğini geride bırakan.', 'Mü\'min, 40:15'],
    [72, 'الأوَّلُ', 'El-Evvel', 'İlk olan', 'Her şeyden önce var olan.', 'Hadîd, 57:3'],
    [73, 'الآخِرُ', 'El-Âhir', 'Son olan', 'Her şeyden sonra var olmaya devam eden.', 'Hadîd, 57:3'],
    [74, 'الظَّاهِرُ', 'Ez-Zâhir', 'Aşikâr olan', 'Kendisini delilleriyle aşikâr kılan.', 'Hadîd, 57:3'],
    [75, 'الْبَاطِنُ', 'El-Bâtın', 'Gizli olan', 'Her şeyin hakikatini bilen, gizli olan.', 'Hadîd, 57:3'],
    [76, 'الْوَالِي', 'El-Vâlî', 'Vali olan', 'Her şeye sahip olan, her işi idare eden.', 'A\'râf, 7:181'],
    [77, 'الْمُتَعَالِي', 'El-Müteâli', 'Yüce olan', 'Bütün mahlukattan yüce olan, her türlü noksanlıktan uzak.', 'R’ad, 13:16'],
    [78, 'الْبَرُّ', 'El-Berr', 'İyilik edici', 'Bütün iyiliklerin ve nimetlerin kaynağı olan.', 'Tahrim, 66:6'],
    [79, 'التَّوَّابُ', 'Et-Tevvâb', 'Çok tövbe alan', 'Kullarının tövbelerini çok kabul eden.', 'Nûh, 71:4'],
    [80, 'الْمُنْتَقِمُ', 'El-Müntakim', 'İntikam alan', 'Zalimlerden intikam alan.', 'Mâide, 5:95'],
    [81, 'العَفُوُّ', 'El-Affûv', 'Çok affeden', 'Büyük günahları bile çok affeden.', 'Mü\'minûn, 23:118'],
    [82, 'الرَّؤُوفُ', 'Er-Raûf', 'Şefkatli', 'Kullarına çok şefkat ve merhamet gösteren.', 'Bakara, 2:143'],
    [83, 'مَالِكُ الْمُلْكِ', 'Mâlikü\'l-Mülk', 'Mülkün sahibi', 'Bütün mülk ve saltanatın sahibi olan.', 'Fâtır, 35:15'],
    [84, 'ذُوالْجَلَالِ وَالْإِكْرَامِ', 'Dzü\'l-Celâli ve\'l-İkrâm', 'Büyüklük ve ikram sahibi', 'Büyüklük ve ikram sahibi olan.', 'Rahmân, 55:27'],
    [85, 'الْمُقْسِطُ', 'El-Muksit', 'Adil olan', 'Adaletle muamele eden.', 'Mâide, 5:42'],
    [86, 'الْجَامِعُ', 'El-Câmi\'', 'Toplayıcı', 'Mahşer gününde herkesi bir araya toplayan.', 'En\'âm, 6:144'],
    [87, 'الْغَنِيُّ', 'El-Ganiyy', 'Zengin olan', 'Hiçbir şeye muhtaç olmayan, zenginliği sınırsız olan.', 'Bakara, 2:263'],
    [88, 'الْمُغْنِي', 'El-Muğnî', 'Zenginlik veren', 'Kullarının ihtiyaçlarını karşılayan, zenginlik veren.', 'Nûr, 24:32'],
    [89, 'الْمَانِعُ', 'El-Mâni\'', 'Engelleyici', 'Dilediğini engelleyen, nimeti gideren.', 'Enfâl, 8:34'],
    [90, 'الضَّارُ', 'Ez-Zarr', 'Zarar verici', 'Dilediğine zarar verebilen.', 'En\'âm, 6:17'],
    [91, 'النَّافِعُ', 'En-Nâfi\'', 'Fayda veren', 'Dilediğine fayda veren.', 'En\'âm, 6:17'],
    [92, 'النُّورُ', 'En-Nûr', 'Nûr sahibi', 'Kâinatı aydınlatan, iman edenlerin kalplerini aydınlatan.', 'Nûr, 24:35'],
    [93, 'الْهَادِي', 'El-Hâdî', 'Doğru yola ileten', 'Kullarını doğru yola ileten.', 'Enbiyâ, 21:56'],
    [94, 'الْبَدِيعُ', 'El-Badî\'', 'Yeni ve eşsiz yaratan', 'Eşi benzeri olmayan yeni şeyler yaratan.', 'Bakara, 2:117'],
    [95, 'الْبَاقِي', 'El-Bâkî', 'Baki olan', 'Hiçbir şeyde fena olmayan, baki olan.', 'Rahmân, 55:26'],
    [96, 'الْوَارِثُ', 'El-Vâris', 'Varis olan', 'Her şeyin mirasçısı olan.', 'Hicr, 15:23'],
    [97, 'الرَّشِيدُ', 'Er-Raşîd', 'Doğru yolu gösteren', 'Kullarını doğru yola ileten.', 'A\'râf, 7:159'],
    [98, 'الصَّبُورُ', 'Es-Sabûr', 'Sabırlı olan', 'En fazla sabır sahibi olan.', 'Bakara, 2:153'],
    [99, 'اللَّهُ', 'Allah', 'İlah', 'Her şeyin yaratıcısı, koruyucusu, rızık vericisi. Cenab-ı Hakk\'ın zât ismi.', 'Bakara, 2:255'],
];

$stmt = $db->getConnection()->prepare(
    "INSERT IGNORE INTO `esmaul_husna` (`number`, `arabic`, `pronunciation`, `turkish_meaning`, `description`, `quran_reference`, `created_at`, `updated_at`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$count = 0;
foreach ($esmalar as $e) {
    $stmt->execute([$e[0], $e[1], $e[2], $e[3], $e[4], $e[5], $now, $now]);
    $count++;
}
echo "   ✔ $count Esmaül Hüsna ismi yüklendi.\n\n";

// =============================================
// DUALAR
// =============================================
echo ">> Dualar yükleniyor...\n";

$duas = [
    // Sabah
    ['Sabah', 'Sabah Akşamı Zikirleri', 'أَصْبَحْنَا وَأَصْبَحَ الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ', 'Esbahna ve esbahel mulku lillâhi vel hamdu lillâh, lâ ilâhe illallâhu vahdehu lâ şerîke leh, lehul mulku ve lehul hamdü ve hüve alâ kulli şey\'in kadîr.', 'Sabah olduk ve mülk Allah\'a aittir. Hamd Allah\'a mahsustur. Allah\'tan başka ilah yoktur. O\'nun ortağı yoktur. Mülk O\'nundur, hamd O\'nundur ve O her şeye kadirdir.', 'Müslim, Zikir, Dua ve Tövbe, 222', 'Sabah kalkınca okunması tavsiye edilen zikirdir. Güne başlarken Allah\'ı anmanın fazileti büyüktür.'],
    ['Sabah', 'Sabah Duası', 'اللَّهُمَّ إِنِّي أَصْبَحْتُ أُشْهِدُكَ وَأُشْهِدُ حَمَلَةَ عَرْشِكَ وَمَلَائِكَتَكَ وَجَمِيعَ خَلْقِكَ أَنَّكَ أَنْتَ اللَّهُ لَا إِلَهَ إِلَّا أَنْتَ وَحْدَكَ لَا شَرِيكَ لَكَ', 'Allahümme innî esbahtu üşhidüke ve üşhidü hamelata arşike ve melâiketek ve cemî’a halgike enneke entellâhü lâ ilâhe illâ ente vahdeke lâ şerîke lek.', 'Allah\'ım! Sabah oldum. Seni, arşının taşıyıcısı meleklerini ve bütün yaratıklarını şahit tutuyorum ki, sen Allah\'sın, senden başka ilah yoktur, birsin, ortağın yoktur.', 'Müslim, Zikir, Dua ve Tövbe, 232', 'Sabah vakti Allah\'ı şahit tutarak kelam-ı tevhid okumanın fazileti anlatılmaktadır.'],
    ['Sabah', 'Sabah Şehadet Duası', 'لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ، لَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِاللَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَلَا نَعْبُدُ إِلَّا إِيَّاهُ، لَهُ النِّعْمَةُ وَلَهُ الْفَضْلُ وَلَهُ الثَّنَاءُ الْحَسَنُ، لَا إِلَهَ إِlā illā Allāhu.', 'Lâ ilâhe illallâhu vahdehu lâ şerîke leh, lehul mulkü ve lehul hamdü ve hüve alâ kulli şey\'in kadîr, lâ havle ve lâ kuvvete illā billâh, lâ ilâhe illallâhu ve lâ na\'budu illâ iyyâh, lehün ni\'metu ve lehül fadlu ve letes senâü\'l hasen, lâ ilâhe illallâhu.', 'Allah\'tan başka ilah yoktur. Ortakları yoktur. Mülk ve hamd O\'nundur. O her şeye kadirdir. Allah\'tan başka güç ve kuvvet yoktur. Biz yalnız O\'na ibadet ederiz. Nimet ve lütuf O\'nundur.', 'Buhârî, Müslim', 'Bu dua sabah namazından sonra okunması tavsiye edilen dualardan biridir.'],

    // Akşam
    ['Akşam', 'Akşam Zikirleri', 'أَمْسَيْنَا وَأَمْسَى الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ', 'Amsaynâ ve amsel mulku lillâhi vel hamdu lillâhi, lâ ilâhe illallâhu vahdehu lâ şerîke leh, lehul mulku ve lehul hamdü ve hüve alâ kulli şey\'in kadîr.', 'Akşam olduk ve mülk Allah\'a aittir. Hamd Allah\'a mahsustur. Allah\'tan başka ilah yoktur. O\'nun ortağı yoktur.', 'Müslim, Zikir, Dua ve Tövbe, 222', 'Akşam vakti okunacak zikirlerden biridir. Geceye Allah\'ı anarak başlamanın fazileti.'],
    ['Akşam', 'Akşam Duası', 'اللَّهُمَّ بِكَ أَمْسَيْنَا وَبِكَ أَصْبَحْنَا، وَبِكَ نَحْيَا وَبِكَ نَمُوتُ وَإِلَيْكَ النُّشُورُ', 'Allahümme bike amsaynâ ve bike esbahna, ve bike nahyâ ve bike nemûtü ve ileyke’n-nüşûr.', 'Allah\'ım! Senin sayende akşama eriştik, senin sayende sabahladık, senin sayede yaşıyoruz ve senin sayende ölüyoruz. Son dönüş de sanadır.', 'Tirmizî, Deavât, 110', 'Her an Allah\'a muhtaç olduğumuzu hatırlatan bir dua. Sabah ve akşam okunması tavsiye edilir.'],

    // Yemek
    ['Yemek', 'Yemek Duası', 'بِسْمِ اللَّهِ وَعَلَى بَرَكَةِ اللَّهِ', 'Bismillâhi ve alâ bereketillâh.', 'Allah\'ın adıyla ve Allah\'ın bereketiyle.', 'Ebû Dâvûd, Tirmizî', 'Yemeğe başlamadan okunacak en kısa dua. Her nimetin Allah\'tan geldiğini hatırlatır.'],
    ['Yemek', 'Yemek Sonrası Duası', 'الْحَمْدُ لِلَّهِ الَّذِي أَطْعَمَنَا وَسَقَانَا وَجَعَلَنَا مُسْلِمِينَ', 'Elhamdü lillâhil-ladhî et\'amenâ vesekânâ ve cealenâ muslimîn.', 'Bizi yediren, içiren ve Müslüman kılan Allah\'a hamdolsun.', 'Ebû Dâvûd, 3850', 'Yemek yedikten sonra okunması sünnettir. Nimetlere şükretmeyi öğretir.'],

    // Yolculuk
    ['Yolculuk', 'Yolculuk Duası', 'سُبْحَانَ الَّذِي سَخَّرَ لَنَا هَذَا وَمَا كُنَّا لَهُ مُقْرِنِينَ وَإِنَّا إِلَى رَبِّنَا لَمُنقَلِبُونَ', 'Sübbânellezî sehhara lenâ hâzâ ve mâ kunnâ lehû mukrinîn, ve innâ ilâ Rabbinâ le munkalibûn.', 'Bize bunu musahhar kılan Allah\'ı tesbih ederiz. Biz bunu kendiliğinden yapacak güçte değildik. Doğrusu Rabbimize döneceğiz.', 'Müslim, Mesâfi, 1342', 'Bineğe binmeden önce okunması tavsiye edilen dua. Yolculuğun güvenli olması için Allah\'a sığınma.'],
    ['Yolculuk', 'Yolculuk Selameti Duası', 'اللَّهُمَّ إِنِّي أَسْأَلُكَ فِي سَفَرِي هَذَا الْبِرَّ وَالتَّقْوَى، وَمِنَ الْعَمَلِ مَا تَرْضَى، اللَّهُمَّ هَوِّنْ عَلَيْنَا سَفَرَنَا هَذَا وَاطْوِ عَنَّا بُعْدَهُ', 'Allahümme innî es\'eluke fî seferî hâzâ\'l birra vet-takvâ, ve minel ameli mâ terdâ,allahümme hevvin aleynâ seferenâ hâzâ vetvı annâ bu\'deh.', 'Allah\'ım! Bu yolculuğumda senden iyilik ve takva istiyorum. Yapacağım amellerin hoşuna gidecek olanını istiyorum. Allah\'ım! Bu yolculuğu bizim için kolaylaştır ve uzaklığını bize yakınlaştır.', 'Müslim, Mesâfi, 1343', 'Yolculuk sırasında okunması önerilen dua. Rabbimizden hayır ve takva dileği.'],

    // Hastalık
    ['Hastalık', 'Hasta Ziyareti Duası', 'لَا بَأْسَ طَهُورٌ إِنْ شَاءَ اللَّهُ', 'Lâ be\'se tahûrun inşâllâh.', 'Bir şey yok, inşallah temizleyicidir (şifa vericidir).', 'Buhârî, Müslim', 'Hasta ziyaretinde okunacak dua. Hasta kişiye moral verir ve şifa duası olarak okunur.'],
    ['Hastalık', 'Şifa Duası', 'اللَّهُمَّ رَبَّ النَّاسِ أَذْهِبِ الْبَأْسَ وَاشْفِ وَأَنْتَ الشَّافِي لَا شِفَاءَ إِلَّا شِفَاؤُكَ شِفَاءً لَا يُغَادِرُ سَقَمًا', 'Allahümme Rabben-nâs ezhibil be\'se veşfi ve enteş-şâfî lâ şifâe illâ şifâuke şifâen lâ yughâdiru sekamâ.', 'Ey insanların Rabbi! Bu hastalığı gider ve şifa ver. Şifa veren ancak sensin. Senin vereceğin şifa hastalığı bırakmaz.', 'Buhârî, Müslim', 'Hastalara okunacak en meşhur dua. Şifa verenin yalnız Allah olduğunu hatırlatır.'],

    // Namaz Sonrası
    ['Namaz Sonrası', 'Tesbih Duası', 'سُبْحَانَ اللَّهِ، وَالْحَمْدُ لِلَّهِ، وَلَا إِلَهَ إِلَّا اللَّهُ، وَاللَّهُ أَكْبَرُ', 'Sübbânellâh, vel hamdü lillâh, ve lâ ilâhe illallâh, vallâhü ekber.', 'Allah\'ı tüm noksanlıklardan tenzih ederim. Hamd Allah\'a aittir. Allah\'tan başka ilah yoktur. Allah en yücedir.', 'Müslim, Salah, 321', 'Her namazdan sonra 33\'er defa okunması sünnettir. Günahların af olmasına vesile olur.'],
    ['Namaz Sonrası', 'Kunut Duaları', 'اللَّهُمَّ اهْدِنِي فِيمَنْ هَدَيْتَ وَعَافِنِي فِيمَنْ عَافَيْتَ وَتَوَلَّنِي فِيمَنْ تَوَلَّيْتَ وَبَارِكْ لِي فِيمَا أَعْطَيْتَ', 'Allahümmehdinî fîmen hedeyt, ve âfinî fîmen âfeyt, ve tevellinî fîmen tevelleyt, ve bârik lî fîmâ a\'teyt.', 'Allah\'ım! Hidayet ettiğin kimseler arasında beni de hidayet eyle. Ğafla sende bulunanlar arasında beni de af et. Dostların arasında bana da dostluk ver. Bana verdiğin nimetlerin bereketini ver.', 'Ebû Dâvûd, Nesâî', 'Vitir namazında okunan Kunut duaları. İlahi yardımı ve bereketi dilek dua.'],
];

$stmt_dua = $db->getConnection()->prepare(
    "INSERT IGNORE INTO `duas` (`category`, `title`, `arabic`, `pronunciation`, `translation`, `source`, `description`, `created_at`, `updated_at`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$count = 0;
foreach ($duas as $d) {
    $stmt_dua->execute([$d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $d[6], $now, $now]);
    $count++;
}
echo "   ✔ $count dua yüklendi.\n\n";

// =============================================
// HADİSLER
// =============================================
echo ">> Hadisler yükleniyor...\n";

$hadiths = [
    ['İman', 'Buhâri', 'İman', '1', '1', 'İmanın Eserleri', null, 'İman eden kimse, Allah\'a, meleklerine, kitaplarına, peygamberlerine, ahiret gününe, kadere, hayrına ve şerrine iman eder.', 'Ebû Hüreyre (r.a.)', 'Sahih, Buhâri'],
    ['İman', 'Müslim', 'İman', '1', '2', 'İmanın Şartları', null, 'İman altı şeydir: Allah\'a iman, meleklere iman, kitaplara iman, peygamberlere iman, ahiret gününe iman, kadere iman.', 'Ebû Hüreyre (r.a.)', 'Sahih, Müslim'],
    ['Namaz', 'Buhâri', 'Namaz', '1', '1', 'Namazın Önemi', null, 'Namaz, dinin direğidir. Kim namazı kılarsa dini direğini dikmiş olur, kim de terk ederse dini direğini yıkmış olur.', 'Câbir (r.a.)', 'Sahih, Müslim'],
    ['Namaz', 'Müslim', 'Namaz', '1', '2', 'Namazın Zamanı', null, 'Beş vakit namaz Allah\'ın farz kıldığı namazlardır. Kim bu namazları kılarsa cennete girer, kim de terk ederse cennete girmez.', 'Ebû Hüreyre (r.a.)', 'Sahih, Müslim'],
    ['Oruç', 'Buhâri', 'Oruç', '1', '1', 'Orucun Fazileti', null, 'Oruçlu olan kimse, kötü söz ve davranışlardan uzak dursun. Eğer birisi kendisine sataşır veya kötü söz söylerse, "Ben oruçluyum" desin.', 'Ebû Hüreyre (r.a.)', 'Sahih, Buhâri'],
    ['Oruç', 'Müslim', 'Oruç', '1', '2', 'Oruçun Sevabı', null, 'Oruçlu olanın ağız kokusu, Allah katında muskadan daha hoştur.', 'Ebû Hüreyre (r.a.)', 'Sahih, Müslim'],
    ['Ahlâk', 'Buhâri', 'Ahlâk', '1', '1', 'Güzel Ahlak', null, 'En hayırlınız, ahlakı en güzel olanınızdır.', 'Enes (r.a.)', 'Sahih, Buhâri'],
    ['Ahlâk', 'Müslim', 'Ahlâk', '1', '2', 'Müslüman Ahlakı', null, 'Müslüman, elinden ve dilinden diğer Müslümanların güvende olduğu kimsedir.', 'Ebû Hüreyre (r.a.)', 'Sahih, Müslim'],
    ['Sabır', 'Buhâri', 'Sabır', '1', '1', 'Sabrın Fazileti', null, 'Sabır, acı bir şeyin tadılması gibidir. Fakat sonucu bal gibi tatlıdır.', 'Enes (r.a.)', 'Sahih, Tirmizî'],
    ['Sabır', 'Müslim', 'Sabır', '1', '2', 'Sabır ve Şükür', null, 'Ne güzeldir sabır! Eğer genişlik olsa idi, herkes sabrederdi. Darlık anında sabreden kimseye Cennet vardır.', 'Ebû Saîd el-Hudrî (r.a.)', 'Sahih, Müslim'],
    ['İman', 'Tirmizî', 'İman', '1', '3', 'İmanın Lezzeti', null, 'İmanın iki lezzeti vardır: Biri iman ettiğin zaman kalbinde hissettiğin lezzet, diğeri de amel ettiğin zaman aldığın lezzet.', 'Enes (r.a.)', 'Hasen, Tirmizî'],
    ['Namaz', 'Ebû Dâvûd', 'Namaz', '1', '3', 'Namazın Faydası', null, 'Namaz, cennetin anahtarıdır. Namaz, cehennemden koruyan bir kalkandır.', 'Ebû Hüreyre (r.a.)', 'Sahih, Ebû Dâvûd'],
];

$stmt_hadith = $db->getConnection()->prepare(
    "INSERT IGNORE INTO `hadiths` (`category`, `source`, `book`, `chapter`, `hadith_number`, `title`, `content_arabic`, `content`, `narrator`, `reliability_note`, `created_at`, `updated_at`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$count = 0;
foreach ($hadiths as $h) {
    $stmt_hadith->execute([$h[0], $h[1], $h[2], $h[3], $h[4], $h[5], $h[6], $h[7], $h[8], $h[9], $now, $now]);
    $count++;
}
echo "   ✔ $count hadis yüklendi.\n\n";

// =============================================
// İSLAMİ OLAYLAR
// =============================================
echo ">> İslami olaylar yükleniyor...\n";

$events = [
    ['Berat Kandili', 'kandil', '15 Şaban 1447', date('2026-03-04'), 'Müslümanların affedildiği ve kurtulduğu gece. Kulların bir yıllık kaderlerinin belirlendiği mübarek gecedir.', 1, 'active'],
    ['Miraç Kandili', 'kandil', '27 Recep 1447', date('2026-01-27'), 'Peygamberimiz (s.a.v.)\'in göğe yükseldiği ve beş vakit namazın farz kılındığı gecedir.', 1, 'active'],
    ['Kadir Gecesi', 'kandil', '27 Ramazan 1446', date('2025-03-27'), 'Bin aydan daha hayırlı olan gece. Kur\'an-ı Kerim\'in indirilmeye başlandığı gecedir.', 1, 'active'],
    ['Ramazan Başlangıcı', 'ramadan', '1 Ramazan 1447', date('2026-04-19'), 'Oruç ayı olan Ramazan\'ın başlangıcı. Sabah namazından akşam namazına kadar oruç tutulur.', 1, 'active'],
    ['Ramazan Bayramı', 'bayram', '1 Şevval 1447', date('2026-05-19'), 'Üç gün kutlanan Ramazan Bayramı. Müşerrek bir bayram olup, tüm Müslümanların birlik ve beraberlik günüdür.', 1, 'active'],
    ['Kurban Bayramı', 'bayram', '10 Zilhicce 1447', date('2026-06-27'), 'Dört gün kutlanan Kurban Bayramı. Hac ibadetinin yapıldığı ve kurban kesildiği mübarek günlerdir.', 1, 'active'],
    ['Arefe Günü', 'arefe', '9 Zilhicce 1447', date('2026-06-26'), 'Kurban Bayramı\'ndan bir önceki gün. Oruç tutulması sünnet olan mübarek gündür.', 1, 'active'],
    ['Hicri Yılbaşı', 'other', '1 Muharrem 1448', date('2026-07-17'), 'İslami takvimin yeni yılı. Muharrem ayının ilk günüdür.', 1, 'active'],
    ['Mevlid Kandili', 'kandil', '12 Rebiülevvel 1448', date('2026-09-05'), 'Peygamberimiz Hz. Muhammed\'in (s.a.v.) doğum günü. O\'na salavat ve selam gönderilen mübarek gecedir.', 1, 'active'],
    ['Şeb-i Arûs', 'other', '27 Safer 1448', date('2026-08-19'), 'Mevlâna Celaleddin-i Rumi\'nin vefat yıldönümü. Konya\'da anma programları düzenlenir.', 1, 'active'],
];

$stmt_event = $db->getConnection()->prepare(
    "INSERT IGNORE INTO `islamic_events` (`name`, `type`, `hijri_date`, `miladi_date`, `description`, `notification_enabled`, `status`, `created_at`, `updated_at`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$count = 0;
foreach ($events as $ev) {
    $stmt_event->execute([$ev[0], $ev[1], $ev[2], $ev[3], $ev[4], $ev[5], $ev[6], $now, $now]);
    $count++;
}
echo "   ✔ $count İslami olay yüklendi.\n\n";

// =============================================
// NAMAZ VAKİTLERİ (İSTANBUL İÇİN)
// =============================================
echo ">> Namaz vakitleri yükleniyor (İstanbul, 30 gün)...\n";

$location = $db->fetch("SELECT id FROM locations WHERE city = 'İstanbul' LIMIT 1");

if (!$location) {
    $db->insert('locations', [
        'country' => 'Türkiye',
        'city' => 'İstanbul',
        'district' => 'Fatih',
        'latitude' => 41.0082376,
        'longitude' => 28.9783589,
        'timezone' => 'Europe/Istanbul',
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    $location = $db->fetch("SELECT id FROM locations WHERE city = 'İstanbul' LIMIT 1");
    echo "   ✔ İstanbul lokasyonu eklendi.\n";
}

$locationId = $location['id'];
$lat = 41.0082376;
$lng = 28.9783589;

$stmt_prayer = $db->getConnection()->prepare(
    "INSERT IGNORE INTO `prayer_times` (`location_id`, `date`, `fajr`, `sunrise`, `dhuhr`, `asr`, `maghrib`, `isha`, `created_at`, `updated_at`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$count = 0;
for ($i = 0; $i < 30; $i++) {
    $date = date('Y-m-d', strtotime("+{$i} days"));
    $times = prayer_times_calc($lat, $lng, $date);

    $stmt_prayer->execute([
        $locationId,
        $times['date'],
        $times['fajr'],
        $times['sunrise'],
        $times['dhuhr'],
        $times['asr'],
        $times['maghrib'],
        $times['isha'],
        $now,
        $now,
    ]);
    $count++;
}
echo "   ✔ $count günlük namaz vakti yüklendi.\n\n";

// =============================================
// SİSTEM AYARLARI
// =============================================
echo ">> Sistem ayarları yükleniyor...\n";

$settings = [
    ['app_name', 'Huzur Vakti', 'string'],
    ['app_version', '1.0.0', 'string'],
    ['maintenance_mode', '0', 'boolean'],
    ['default_theme', 'light', 'string'],
    ['default_language', 'tr', 'string'],
    ['default_calculation_method', 'diyanet', 'string'],
    ['mail_host', 'smtp.gmail.com', 'string'],
    ['mail_port', '587', 'string'],
    ['push_enabled', '1', 'boolean'],
    ['max_users', '10000', 'integer'],
    ['registration_enabled', '1', 'boolean'],
    ['adhan_enabled', '1', 'boolean'],
    ['daily_verse_enabled', '1', 'boolean'],
    ['daily_hadith_enabled', '1', 'boolean'],
];

$stmt_setting = $db->getConnection()->prepare(
    "INSERT IGNORE INTO `system_settings` (`setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`)
     VALUES (?, ?, ?, ?, ?)"
);

$count = 0;
foreach ($settings as $s) {
    $stmt_setting->execute([$s[0], $s[1], $s[2], $now, $now]);
    $count++;
}
echo "   ✔ $count sistem ayarı yüklendi.\n\n";

echo "╔══════════════════════════════════════════╗\n";
echo "║   Veri yükleme başarıyla tamamlandı!     ║\n";
echo "╚══════════════════════════════════════════╝\n";
