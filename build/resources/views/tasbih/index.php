<div x-data="tasbihApp()" @keydown.space.prevent="increment()">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                    <circle cx="12" cy="12" r="3" fill="currentColor"/>
                </svg>
                Dijital Tespih
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Dhikr Selector -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Zikir Seçimi</label>
            <select x-model="selectedDhikr" @change="resetCounter()"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none transition">
                <option value="subhanallah">Subhanallah (33)</option>
                <option value="elhamdulillah">Elhamdülillah (33)</option>
                <option value="allahuekber">Allahu Ekber (33)</option>
                <option value="estagfirullah">Estağfirullah (100)</option>
                <option value="salavat">Salavat (100)</option>
                <option value="kelimeitevhid">Kelime-i Tevhid (100)</option>
            </select>
        </div>

        <!-- Current Dhikr Display -->
        <div class="text-center">
            <p class="text-lg text-gray-600 mb-1" x-text="currentDhikr.name"></p>
            <p class="text-2xl font-bold text-emerald-700 font-arabic" x-text="currentDhikr.arabic"></p>
        </div>

        <!-- Counter Display -->
        <div class="flex justify-center">
            <div class="relative">
                <div class="w-56 h-56 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-full flex items-center justify-center shadow-2xl cursor-pointer select-none active:scale-95 transition-transform duration-150"
                    @click="increment()" :class="{'animate-pulse': animateCounter}">
                    <div class="text-center">
                        <span class="text-6xl font-bold text-white" x-text="counter"></span>
                        <p class="text-emerald-200 text-sm mt-1">/ <span x-text="target"></span></p>
                    </div>
                </div>

                <!-- Progress Ring -->
                <svg class="absolute inset-0 w-full h-full -rotate-90 pointer-events-none" viewBox="0 0 224 224">
                    <circle cx="112" cy="112" r="108" stroke="rgba(255,255,255,0.2)" stroke-width="6" fill="none"/>
                    <circle cx="112" cy="112" r="108" stroke="white" stroke-width="6" fill="none"
                        :stroke-dasharray="678.58"
                        :stroke-dashoffset="678.58 - (678.58 * Math.min(100, (counter / target) * 100) / 100)"
                        stroke-linecap="round" class="transition-all duration-300"/>
                </svg>
            </div>
        </div>

        <!-- Progress Indicator -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm text-gray-600">İlerleme</span>
                <span class="text-sm font-medium text-emerald-600" x-text="Math.floor((counter / target) * 100) + '%'"></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-gradient-to-r from-emerald-500 to-emerald-400 h-3 rounded-full transition-all duration-300"
                    :style="'width: ' + Math.min(100, (counter / target) * 100) + '%'"></div>
            </div>
        </div>

        <!-- Control Buttons -->
        <div class="grid grid-cols-3 gap-3">
            <button @click="increment()"
                class="py-4 bg-emerald-600 text-white rounded-2xl font-bold text-lg hover:bg-emerald-700 active:scale-95 transition-all shadow-lg flex flex-col items-center gap-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/>
                </svg>
                +1
            </button>
            <button @click="resetCounter()"
                class="py-4 bg-gray-200 text-gray-700 rounded-2xl font-bold text-lg hover:bg-gray-300 active:scale-95 transition-all shadow-lg flex flex-col items-center gap-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Sıfırla
            </button>
            <button @click="saveSession()"
                class="py-4 bg-gold-500 text-white rounded-2xl font-bold text-lg hover:bg-gold-600 active:scale-95 transition-all shadow-lg flex flex-col items-center gap-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Kaydet
            </button>
        </div>

        <!-- Target Count Input -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <div class="flex items-center gap-3">
                <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Hedef Sayı:</label>
                <input type="number" x-model.number="target" min="1" max="10000"
                    class="flex-1 px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none text-center font-medium">
            </div>
        </div>

        <!-- Settings -->
        <div class="bg-white rounded-2xl shadow-md p-4 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-gray-700 font-medium">Titreşim</span>
                </div>
                <button @click="vibrationEnabled = !vibrationEnabled"
                    class="w-12 h-6 rounded-full transition-colors duration-300"
                    :class="vibrationEnabled ? 'bg-emerald-500' : 'bg-gray-300'">
                    <div class="w-5 h-5 bg-white rounded-full shadow-md transform transition-transform duration-300"
                        :class="vibrationEnabled ? 'translate-x-6' : 'translate-x-0.5'"></div>
                </button>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                    </svg>
                    <span class="text-gray-700 font-medium">Ses</span>
                </div>
                <button @click="soundEnabled = !soundEnabled"
                    class="w-12 h-6 rounded-full transition-colors duration-300"
                    :class="soundEnabled ? 'bg-emerald-500' : 'bg-gray-300'">
                    <div class="w-5 h-5 bg-white rounded-full shadow-md transform transition-transform duration-300"
                        :class="soundEnabled ? 'translate-x-6' : 'translate-x-0.5'"></div>
                </button>
            </div>
        </div>

        <!-- History -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Geçmiş
            </h3>
            <div class="space-y-2" x-show="history.length > 0">
                <template x-for="(item, index) in history.slice().reverse().slice(0, 5)" :key="index">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                        <div>
                            <p class="font-medium text-gray-800" x-text="item.dhikr"></p>
                            <p class="text-xs text-gray-500" x-text="item.date"></p>
                        </div>
                        <span class="text-emerald-600 font-bold" x-text="item.count + ' kez'"></span>
                    </div>
                </template>
            </div>
            <p x-show="history.length === 0" class="text-center text-gray-400 py-4">Henüz kayıt yok</p>
        </div>

        <!-- Stats -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                İstatistikler
            </h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-emerald-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-emerald-600" x-text="totalSessions"></p>
                    <p class="text-sm text-gray-600">Toplam Seans</p>
                </div>
                <div class="bg-gold-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-gold-600" x-text="totalCounts"></p>
                    <p class="text-sm text-gray-600">Toplam Zikir</p>
                </div>
                <div class="bg-blue-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-blue-600" x-text="todayCounts"></p>
                    <p class="text-sm text-gray-600">Bugünkü Zikir</p>
                </div>
                <div class="bg-purple-50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-purple-600" x-text="longestSession"></p>
                    <p class="text-sm text-gray-600">En Uzun Seans</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        function tasbihApp() {
            return {
                counter: 0,
                target: 33,
                vibrationEnabled: true,
                soundEnabled: true,
                animateCounter: false,
                selectedDhikr: 'subhanallah',
                history: [
                    { dhikr: 'Subhanallah', count: 33, date: '08.07.2026 08:30' },
                    { dhikr: 'Elhamdülillah', count: 33, date: '08.07.2026 12:15' },
                    { dhikr: 'Allahu Ekber', count: 33, date: '08.07.2026 18:45' },
                    { dhikr: 'Salavat', count: 50, date: '07.07.2026 21:00' }
                ],
                dhikrs: {
                    subhanallah: { name: 'Subhanallah', arabic: 'سُبْحَانَ اللَّه', defaultTarget: 33 },
                    elhamdulillah: { name: 'Elhamdülillah', arabic: 'الْحَمْدُ لِلَّه', defaultTarget: 33 },
                    allahuekber: { name: 'Allahu Ekber', arabic: 'اللَّهُ أَكْبَر', defaultTarget: 33 },
                    estagfirullah: { name: 'Estağfirullah', arabic: 'أَسْتَغْفِرُ اللَّه', defaultTarget: 100 },
                    salavat: { name: 'Salavat', arabic: 'اللَّهُمَّ صَلِّ عَلَى مُحَمَّد', defaultTarget: 100 },
                    kelimeitevhid: { name: 'Kelime-i Tevhid', arabic: 'لَا إِلَهَ إِلَّا اللَّه', defaultTarget: 100 }
                },

                get currentDhikr() {
                    return this.dhikrs[this.selectedDhikr];
                },

                get totalSessions() {
                    return this.history.length;
                },

                get totalCounts() {
                    return this.history.reduce((sum, h) => sum + h.count, 0) + this.counter;
                },

                get todayCounts() {
                    return this.counter;
                },

                get longestSession() {
                    return Math.max(...this.history.map(h => h.count), this.counter);
                },

                increment() {
                    this.counter++;
                    this.animateCounter = true;
                    setTimeout(() => { this.animateCounter = false; }, 100);

                    if (this.vibrationEnabled && navigator.vibrate) {
                        navigator.vibrate(10);
                    }

                    if (this.counter >= this.target) {
                        if (this.vibrationEnabled && navigator.vibrate) {
                            navigator.vibrate([100, 50, 100]);
                        }
                    }
                },

                resetCounter() {
                    this.counter = 0;
                    this.target = this.dhikrs[this.selectedDhikr].defaultTarget;
                },

                saveSession() {
                    if (this.counter > 0) {
                        this.history.push({
                            dhikr: this.currentDhikr.name,
                            count: this.counter,
                            date: new Date().toLocaleString('tr-TR')
                        });
                        this.counter = 0;
                        alert('Zikir kaydedildi!');
                    }
                }
            };
        }
    </script>
</div>
