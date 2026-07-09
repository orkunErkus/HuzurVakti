<div x-data="dashboard()" class="max-w-lg mx-auto px-4 py-6">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50 -mx-4 px-4 py-3 flex items-center justify-between mb-6">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <span class="font-bold text-emerald-800 text-lg">Huzur Vakti</span>
        </div>
        <a href="/namaz" class="text-sm text-emerald-600 font-medium flex items-center gap-1">
            Tüm Vakitler
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </header>

    <!-- Clock Card -->
    <div class="bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 rounded-3xl shadow-2xl p-6 mb-6 text-white relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-40 h-40 bg-white opacity-5 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-white opacity-5 rounded-full -ml-12 -mb-12"></div>
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 400 200" fill="none">
                <circle cx="350" cy="50" r="80" stroke="white" stroke-width="0.5"/>
                <circle cx="350" cy="50" r="60" stroke="white" stroke-width="0.5"/>
                <circle cx="350" cy="50" r="40" stroke="white" stroke-width="0.5"/>
                <path d="M0 150 Q100 100 200 150 T400 150" stroke="white" stroke-width="0.5" fill="none"/>
            </svg>
        </div>

        <div class="relative">
            <!-- Greeting -->
            <div class="mb-4">
                <h1 class="text-2xl font-bold">Esselamu Aleyküm</h1>
                <p class="text-emerald-100 text-sm mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-1 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span x-text="currentDate"><?php echo e(date('d F Y')); ?></span>
                    <span class="mx-2 opacity-50">•</span>
                    <span class="text-emerald-200"><?php echo e($hijriDate); ?></span>
                </p>
            </div>

            <!-- Countdown Display -->
            <div x-show="nextPrayer">
                <div class="bg-white/15 backdrop-blur-sm rounded-2xl px-5 py-5 border border-white/10 mb-4">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <div class="text-emerald-200 text-xs font-medium tracking-wide mb-1">BIR SONRAKI VAKIT</div>
                            <div class="text-3xl font-black" x-text="nextPrayer?.name || '--'"></div>
                        </div>
                        <div class="text-right">
                            <div class="text-emerald-200 text-xs font-medium tracking-wide mb-1">VAKIT</div>
                            <div class="text-2xl font-bold font-mono" x-text="nextPrayer?.time || '--:--'"></div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full bg-white/10 rounded-full h-2 mb-3">
                        <div class="bg-white/70 h-2 rounded-full transition-all duration-1000" :style="`width: ${countdownProgress}%`"></div>
                    </div>

                    <div class="flex items-center justify-center gap-1.5">
                        <span class="text-emerald-200 text-sm">Kalan süre:</span>
                        <span class="text-4xl font-black font-mono tracking-wider" x-text="countdownMinutes">--</span>
                        <span class="text-emerald-200 text-lg font-semibold">dakika</span>
                    </div>
                </div>

                <!-- Mini Prayer Timeline -->
                <div class="grid grid-cols-6 gap-1">
                    <template x-for="(prayer, i) in todayTimes" :key="prayer.name">
                        <div class="text-center py-2 rounded-xl transition-all"
                            :class="{
                                'bg-white/20 border border-white/30': prayer.status === 'current',
                                'bg-white/10': prayer.status === 'next',
                                'opacity-40': prayer.status === 'past'
                            }">
                            <div class="text-[10px] text-emerald-200 truncate" x-text="prayer.name.substring(0,3)"></div>
                            <div class="text-xs font-bold font-mono mt-0.5" x-text="prayer.time.substring(0,5)"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Loading -->
            <div x-show="loading" class="text-center py-4">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-2 border-white/30 border-t-white mb-2"></div>
                <p class="text-emerald-200 text-sm">Namaz vakitleri yükleniyor...</p>
            </div>

            <!-- No prayer data yet -->
            <div x-show="!nextPrayer && !loading" class="text-center py-4">
                <p class="text-emerald-200 text-sm">Konum seçerek namaz vakitlerini görüntüleyin</p>
            </div>
        </div>
    </div>

    <!-- Location Selector -->
    <div class="bg-white rounded-2xl shadow-lg p-3 mb-6 flex items-center gap-2">
        <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div class="flex-1 relative">
            <input type="text" x-model="searchQuery" @input="filterCities()" placeholder="Konumunuzu seçin..."
                class="w-full px-3 py-2 bg-gray-50 border-0 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            <div x-show="showCityList && filteredCities.length > 0"
                class="absolute z-20 w-full bg-white border border-gray-200 rounded-xl mt-1 max-h-56 overflow-y-auto shadow-xl left-0">
                <template x-for="city in filteredCities" :key="city.id">
                    <div @click="selectCity(city)" class="px-4 py-2.5 hover:bg-emerald-50 cursor-pointer border-b border-gray-100 last:border-0 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        <div>
                            <span class="font-semibold text-gray-800" x-text="city.city"></span>
                            <span class="text-gray-400 mx-1">/</span>
                            <span class="text-gray-500" x-text="city.region"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        <button @click="getGPSLocation()" class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0 text-emerald-600 hover:bg-emerald-200 transition" title="GPS ile bul">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
        </button>
    </div>

    <!-- No Location Prompt -->
    <div x-show="!selectedCity && !loading" class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl p-5 mb-6 text-center">
        <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
        </div>
        <p class="text-amber-800 font-semibold text-sm">Namaz vakitlerini görmek için</p>
        <p class="text-amber-600 text-xs mt-1">Yukarıdan konumunuzu seçin veya GPS butonuna basın</p>
    </div>

    <!-- Prayer Times -->
    <div x-show="todayTimes.length > 0" class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-5 py-3 flex items-center justify-between">
            <h3 class="font-semibold text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Namaz Vakitleri
            </h3>
            <a href="/namaz" class="text-emerald-100 text-xs font-medium flex items-center gap-1 hover:text-white transition">
                Detaylı
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="p-4">
            <div class="space-y-1">
                <template x-for="prayer in todayTimes" :key="prayer.name">
                    <div class="flex items-center justify-between py-2.5 px-3 rounded-xl transition-all duration-300"
                        :class="{
                            'bg-emerald-50 border border-emerald-200 shadow-sm': prayer.status === 'current',
                            'bg-amber-50 border border-amber-200': prayer.status === 'next',
                            'opacity-50': prayer.status === 'past'
                        }">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold"
                                :class="{
                                    'bg-emerald-500 text-white': prayer.status === 'current',
                                    'bg-amber-400 text-white': prayer.status === 'next',
                                    'bg-gray-100 text-gray-400': prayer.status === 'past',
                                    'bg-emerald-50 text-emerald-600': prayer.status === 'future'
                                }" x-text="prayer.name.charAt(0)"></div>
                            <span class="font-medium text-sm"
                                :class="{'text-emerald-700': prayer.status === 'current', 'text-amber-700': prayer.status === 'next', 'text-gray-800': true}"
                                x-text="prayer.name"></span>
                            <span x-show="prayer.status === 'current'" class="text-[10px] bg-emerald-500 text-white px-1.5 py-0.5 rounded-full font-semibold">ŞU AN</span>
                            <span x-show="prayer.status === 'next'" class="text-[10px] bg-amber-400 text-white px-1.5 py-0.5 rounded-full font-semibold">SIRADAKİ</span>
                        </div>
                        <span class="font-bold font-mono text-sm"
                            :class="{'text-emerald-600': prayer.status === 'current', 'text-amber-600': prayer.status === 'next', 'text-gray-400': prayer.status === 'past', 'text-gray-700': prayer.status === 'future'}"
                            x-text="prayer.time"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Daily Verse Card -->
    <?php if ($dailyVerse): ?>
    <div class="bg-white rounded-2xl shadow-lg p-5 mb-6 border-l-4 border-gold-400">
        <div class="flex items-start">
            <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800 mb-2">Günün ayeti</h3>
                <p class="text-gray-600 text-sm leading-relaxed mb-3 italic">
                    "<?php echo e($dailyVerse['text'] ?? ''); ?>"
                </p>
                <p class="text-gold-600 text-xs font-medium"><?php echo e($dailyVerse['surah_info'] ?? ''); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Daily Hadith Card -->
    <?php if ($dailyHadith): ?>
    <div class="bg-white rounded-2xl shadow-lg p-5 mb-6 border-l-4 border-emerald-400">
        <div class="flex items-start">
            <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800 mb-2">Günün hadisi</h3>
                <p class="text-gray-600 text-sm leading-relaxed mb-3">
                    <?php echo e($dailyHadith['text'] ?? ''); ?>
                </p>
                <p class="text-emerald-600 text-xs font-medium"><?php echo e($dailyHadith['source'] ?? ''); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Actions Grid -->
    <div class="mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Hızlı Erişim</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="/tesbih" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Tesbih</span>
                <span class="text-gray-500 text-xs mt-1">Zikir sayacı</span>
            </a>
            <a href="/hatim" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-gold-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Hatim</span>
                <span class="text-gray-500 text-xs mt-1">Kur'an okuma</span>
            </a>
            <a href="/kible" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Kıble</span>
                <span class="text-gray-500 text-xs mt-1">Kıble yönü</span>
            </a>
            <a href="/hadis" class="bg-white rounded-2xl shadow-lg p-5 flex flex-col items-center justify-center hover:shadow-xl transition-shadow">
                <div class="w-14 h-14 bg-gold-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <span class="font-semibold text-gray-800">Hadis</span>
                <span class="text-gray-500 text-xs mt-1">Peygamberimiz</span>
            </a>
        </div>
    </div>
</div>

<script>
    const MONTHS_TR = ['Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];
    const DAYS_TR = ['Pazar','Pazartesi','Salı','Çarşamba','Perşembe','Cuma','Cumartesi'];

    function formatDeviceDate(d) {
        return d.getDate() + ' ' + MONTHS_TR[d.getMonth()] + ' ' + d.getFullYear() + ', ' + DAYS_TR[d.getDay()];
    }

    function dashboard() {
        return {
            currentDate: '',
            searchQuery: '',
            showCityList: false,
            selectedCity: null,
            locationName: '',
            filteredCities: [],
            todayTimes: [],
            nextPrayer: null,
            allPrayerData: [],
            loading: false,
            searchTimeout: null,
            countdownMinutes: '--',
            countdownProgress: 0,
            countdownInterval: null,

            init() {
                this.updateDate();
                setInterval(() => this.updateDate(), 60000);

                const saved = localStorage.getItem('diyanet_location');
                if (saved) {
                    const loc = JSON.parse(saved);
                    this.selectedCity = loc;
                    this.searchQuery = loc.city + (loc.region !== loc.city ? ' / ' + loc.region : '');
                    this.locationName = loc.city + ' / ' + loc.region;
                    this.fetchPrayerTimes();
                }
            },

            updateDate() {
                this.currentDate = formatDeviceDate(new Date());
            },

            filterCities() {
                clearTimeout(this.searchTimeout);
                if (this.searchQuery.length < 2) {
                    this.filteredCities = [];
                    this.showCityList = false;
                    return;
                }
                this.searchTimeout = setTimeout(() => {
                    fetch('/api/v1/diyanet/search?q=' + encodeURIComponent(this.searchQuery))
                        .then(r => r.json())
                        .then(data => {
                            this.filteredCities = (data.data || []).map(c => ({
                                id: c.id, country: c.country, city: c.city, region: c.region
                            }));
                            this.showCityList = this.filteredCities.length > 0;
                        })
                        .catch(() => { this.filteredCities = []; this.showCityList = false; });
                }, 300);
            },

            selectCity(city) {
                this.selectedCity = city;
                this.searchQuery = city.city + ' / ' + city.region;
                this.locationName = city.city + ' / ' + city.region;
                this.showCityList = false;
                localStorage.setItem('diyanet_location', JSON.stringify(city));
                this.fetchPrayerTimes();
            },

            getGPSLocation() {
                if (!navigator.geolocation) { alert('Konum desteği bulunamadı.'); return; }
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        fetch('/api/v1/diyanet/search?q=' + encodeURIComponent(pos.coords.latitude + ',' + pos.coords.longitude))
                            .then(r => r.json())
                            .then(data => { if (data.data && data.data.length > 0) this.selectCity(data.data[0]); })
                            .catch(() => alert('Konum aranamadı.'));
                    },
                    () => alert('Konum izni reddedildi.')
                );
            },

            fetchPrayerTimes() {
                if (!this.selectedCity) return;
                this.loading = true;

                fetch('/api/v1/diyanet/prayertimes?location_id=' + this.selectedCity.id)
                    .then(r => r.json())
                    .then(data => {
                        this.allPrayerData = data.data || [];
                        this.processTodayTimes();
                        this.loading = false;
                    })
                    .catch(() => { this.loading = false; });
            },

            processTodayTimes() {
                const now = new Date();
                const today = now.getFullYear() + '-' +
                    String(now.getMonth() + 1).padStart(2, '0') + '-' +
                    String(now.getDate()).padStart(2, '0');
                const todayData = this.allPrayerData.find(d => d.date && d.date.substring(0, 10) === today);
                if (!todayData) { this.todayTimes = []; return; }

                const prayerMap = [
                    { key: 'fajr', name: 'İmsak' },
                    { key: 'sun', name: 'Güneş' },
                    { key: 'dhuhr', name: 'Öğle' },
                    { key: 'asr', name: 'İkindi' },
                    { key: 'maghrib', name: 'Akşam' },
                    { key: 'isha', name: 'Yatsı' }
                ];

                const currentMinutes = now.getHours() * 60 + now.getMinutes();
                let nextFound = false;

                this.todayTimes = prayerMap.map(p => {
                    const time = todayData[p.key];
                    if (!time) return { name: p.name, time: '--:--', status: 'future', totalMinutes: 9999 };
                    const [h, m] = time.split(':').map(Number);
                    const prayerMinutes = h * 60 + m;
                    let status = 'past';
                    if (prayerMinutes < currentMinutes) status = 'past';
                    else if (prayerMinutes === currentMinutes) status = 'current';
                    else if (!nextFound) { status = 'next'; nextFound = true; }
                    else status = 'future';
                    return { name: p.name, time, status, totalMinutes: prayerMinutes };
                });

                let next = this.todayTimes.find(p => p.status === 'next' || p.status === 'current');

                if (!next) {
                    const tomorrow = this.allPrayerData.find(d => {
                        if (!d.date) return false;
                        const dDate = new Date(d.date);
                        const tDate = new Date(now);
                        tDate.setDate(tDate.getDate() + 1);
                        return d.date.substring(0, 10) === tDate.getFullYear() + '-' +
                            String(tDate.getMonth() + 1).padStart(2, '0') + '-' +
                            String(tDate.getDate()).padStart(2, '0');
                    });
                    if (tomorrow && tomorrow.fajr) {
                        const [h, m] = tomorrow.fajr.split(':').map(Number);
                        next = { name: 'Yarın İmsak', time: tomorrow.fajr, status: 'next', totalMinutes: h * 60 + m };
                    }
                }

                this.nextPrayer = next || null;
                this.startCountdown();
            },

            startCountdown() {
                if (this.countdownInterval) clearInterval(this.countdownInterval);

                const update = () => {
                    if (!this.nextPrayer) {
                        this.countdownMinutes = '--';
                        this.countdownProgress = 0;
                        return;
                    }

                    const now = new Date();
                    const currentTotalMinutes = now.getHours() * 60 + now.getMinutes();
                    const targetMinutes = this.nextPrayer.totalMinutes;

                    let remaining;
                    if (this.nextPrayer.name === 'Yarın İmsak') {
                        remaining = (24 * 60 - currentTotalMinutes) + targetMinutes;
                    } else {
                        remaining = targetMinutes - currentTotalMinutes;
                    }

                    if (remaining <= 0) {
                        this.processTodayTimes();
                        return;
                    }

                    this.countdownMinutes = remaining.toString();

                    let prevMinutes;
                    if (this.nextPrayer.name === 'Yarın İmsak') {
                        const lastPrayer = [...this.todayTimes].reverse().find(p => p.totalMinutes < 9999);
                        prevMinutes = lastPrayer ? lastPrayer.totalMinutes : currentTotalMinutes;
                        const totalSpan = (24 * 60 - prevMinutes) + targetMinutes;
                        const elapsed = totalSpan - remaining;
                        this.countdownProgress = Math.min(Math.max((elapsed / totalSpan) * 100, 0), 100);
                    } else {
                        const prevPrayer = [...this.todayTimes].reverse().find(p => p.totalMinutes < targetMinutes);
                        prevMinutes = prevPrayer ? prevPrayer.totalMinutes : targetMinutes - 60;
                        const totalSpan = targetMinutes - prevMinutes;
                        const elapsed = totalSpan - remaining;
                        this.countdownProgress = Math.min(Math.max((elapsed / totalSpan) * 100, 0), 100);
                    }
                };

                update();
                this.countdownInterval = setInterval(update, 1000);
            }
        };
    }
</script>
