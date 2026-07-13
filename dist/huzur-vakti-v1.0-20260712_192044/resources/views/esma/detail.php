<div x-data="esmaDetail()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <a href="/esma" class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Esmaül Hüsna
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Large Arabic Name -->
        <div class="text-center py-8">
            <p class="text-6xl font-bold font-arabic text-emerald-700 mb-4" x-text="esma.arabic"></p>
            <h1 class="text-2xl font-bold text-gray-800" x-text="esma.pronunciation"></h1>
            <p class="text-lg text-emerald-600 mt-1" x-text="esma.meaning"></p>
        </div>

        <!-- Description -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold text-gray-700">Açıklama</span>
            </div>
            <p class="text-gray-600 leading-relaxed" x-text="esma.description"></p>
        </div>

        <!-- Quran Reference -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span class="font-semibold text-gray-700">Kur'an Referansı</span>
            </div>
            <p class="text-gray-600 leading-relaxed" x-text="esma.quranReference"></p>
        </div>

        <!-- Virtue -->
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold text-emerald-800">Fazileti</span>
            </div>
            <p class="text-emerald-700 leading-relaxed" x-text="esma.virtue"></p>
        </div>

        <!-- Zikir Counter -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="font-semibold text-gray-700 mb-4 text-center">Zikir Sayacı</h3>

            <div class="text-center mb-6">
                <div class="w-40 h-40 mx-auto bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-full flex items-center justify-center shadow-lg border-4 border-emerald-300">
                    <span class="text-5xl font-bold text-emerald-700" x-text="counter"></span>
                </div>
                <p class="text-sm text-gray-500 mt-2" x-text="'Hedef: ' + target"></p>
            </div>

            <!-- Progress -->
            <div class="mb-6">
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-400 h-3 rounded-full transition-all duration-300"
                        :style="'width: ' + Math.min(100, (counter / target) * 100) + '%'"></div>
                </div>
                <p class="text-center text-sm text-gray-500 mt-1" x-text="counter + ' / ' + target"></p>
            </div>

            <!-- Target Input -->
            <div class="flex items-center gap-2 mb-4">
                <label class="text-sm text-gray-600">Hedef Sayı:</label>
                <input type="number" x-model="target" min="1" max="10000"
                    class="w-24 px-3 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none text-center">
            </div>

            <!-- Buttons -->
            <div class="grid grid-cols-3 gap-3 mb-4">
                <button @click="counter++"
                    class="py-4 bg-emerald-600 text-white rounded-xl font-bold text-lg hover:bg-emerald-700 active:scale-95 transition-all shadow-md">
                    +1
                </button>
                <button @click="counter = Math.max(0, counter - 1)"
                    class="py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-300 active:scale-95 transition-all">
                    -1
                </button>
                <button @click="counter = 0"
                    class="py-4 bg-red-100 text-red-600 rounded-xl font-bold text-lg hover:bg-red-200 active:scale-95 transition-all">
                    Sıfırla
                </button>
            </div>

            <button @click="saveCount()"
                class="w-full py-3 bg-gold-500 text-white rounded-xl font-medium hover:bg-gold-600 transition shadow-md">
                Kaydet
            </button>
        </div>

        <!-- Share Button -->
        <button @click="shareEsma()"
            class="w-full py-3 bg-white border border-gray-200 rounded-xl font-medium text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
            </svg>
            Paylaş
        </button>
    </main>

    <script>
        function esmaDetail() {
            return {
                counter: 0,
                target: 33,
                esma: {
                    arabic: 'الرَّحْمَن',
                    pronunciation: 'Er-Rahmân',
                    meaning: 'Pek Esirgeyen',
                    description: 'Er-Rahmân ismi, Allah\'ın tüm mahlûkatına sonsuz merhamet ve şefkatle muamele ettiğini ifade eder. Bu isim, Rahman\'ın tüm yaratılmışlara eşit derecede merhamet gösterdiğini, her birine rızık ve nimet verdiğini belirtir. Dünya ve ahiretteki tüm nimetler bu ismin tecellisidir.',
                    quranReference: 'Bu isim Kur\'an-ı Kerim\'de 13 ayette geçmektedir. En bilinen kullanımlarından biri Fatiha Suresi\'nin 3. ayetidir: "Rahman, Rahim" (Bismillahirrahmanirrahim). Ayrıca Bakara Suresi 163, İsrâ Suresi 110 ve Mülk Suresi 1. ayetlerinde de yer almaktadır.',
                    virtue: 'Bu ismi şerifi okuyan kimsenin kalplerine merhamet ve şefkat dolar. Peygamberimiz (s.a.v.) "Allah\'ın Rahman ismini okuyan kimsenin kalbine Allah\'ın rahmeti nüfuz eder" buyurmuştur. Rahman\'ı zikreden kimsenin duası kabul olur, kalbi yumuşar.'
                },

                saveCount() {
                    alert(this.counter + ' kez zikir kaydedildi!');
                },

                shareEsma() {
                    if (navigator.share) {
                        navigator.share({
                            title: this.esma.pronunciation,
                            text: this.esma.arabic + '\n\n' + this.esma.meaning + '\n\n' + this.esma.virtue,
                            url: window.location.href
                        });
                    } else {
                        navigator.clipboard.writeText(this.esma.arabic + '\n\n' + this.esma.meaning + '\n\n' + this.esma.virtue);
                        alert('Panoya kopyalandı!');
                    }
                }
            };
        }
    </script>
</div>
