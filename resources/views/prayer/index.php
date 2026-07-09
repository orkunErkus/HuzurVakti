<div x-data="prayerTimes()" x-init="init()">

    <!-- Header -->
    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Namaz Vakitleri
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">

        <!-- Location Selector -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <div class="flex items-center gap-3 mb-3">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <h2 class="font-semibold text-gray-800">Konum Seçimi</h2>
            </div>
            <div class="flex gap-2">
                <div class="flex-1 relative">
                    <input type="text" x-model="searchQuery" @input="filterCities()" placeholder="İl veya ilçe ara..."
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
                    <div x-show="showCityList && filteredCities.length > 0"
                        class="absolute z-10 w-full bg-white border border-gray-200 rounded-xl mt-1 max-h-48 overflow-y-auto shadow-lg">
                        <template x-for="city in filteredCities" :key="city.id">
                            <div @click="selectCity(city)"
                                class="px-4 py-2 hover:bg-emerald-50 cursor-pointer border-b border-gray-100 last:border-0"
                                x-text="city.name">
                            </div>
                        </template>
                    </div>
                </div>
                <button @click="getGPSLocation()"
                    class="px-4 py-2.5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    GPS
                </button>
            </div>
            <p x-show="selectedCity" class="text-sm text-emerald-600 mt-2 font-medium" x-text="selectedCity ? selectedCity.name + ', Türkiye' : ''"></p>
        </div>

        <!-- Calculation Method -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Hesaplama Yöntemi</label>
            <select x-model="calcMethod" @change="fetchPrayerTimes()"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none transition">
                <option value="diyanet">Diyanet İşleri Başkanlığı</option>
                <option value="mwl">Müslüman Dünya Ligi (MWL)</option>
                <option value="isna">İslam Kuzey Amerika (ISNA)</option>
                <option value="egypt">Mısır Genel Otoritesi</option>
                <option value="karachi">Karachi Üniversitesi</option>
                <option value="tehran">Tahran Üniversitesi</option>
                <option value="jafari">Jafari (Şii Ca'feri)</option>
            </select>
        </div>

        <!-- Today's Prayer Times -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-4 py-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-white font-semibold">Bugünün Namaz Vakitleri</h2>
                    <span class="text-emerald-100 text-sm" x-text="todayDate"></span>
                </div>
            </div>

            <!-- Next Prayer Banner -->
            <div x-show="nextPrayer" class="bg-gold-50 border-l-4 border-gold-500 p-3 mx-4 mt-4 rounded-r-xl">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="text-sm font-medium text-gold-800">Sıradaki Vakit: <strong x-text="nextPrayer?.name"></strong> - <span x-text="nextPrayer?.time"></span></span>
                </div>
            </div>

            <div class="p-4 space-y-3">
                <template x-for="(prayer, index) in todayTimes" :key="prayer.name">
                    <div class="flex items-center justify-between p-3 rounded-xl transition-all duration-300"
                        :class="{
                            'bg-emerald-50 border-2 border-emerald-400 shadow-md': prayer.status === 'current',
                            'bg-gold-50 border border-gold-200': prayer.status === 'next',
                            'bg-gray-50 opacity-70': prayer.status === 'past',
                            'bg-white border border-gray-100': prayer.status === 'future'
                        }">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center"
                                :class="{
                                    'bg-emerald-500 text-white': prayer.status === 'current',
                                    'bg-gold-400 text-white': prayer.status === 'next',
                                    'bg-gray-200 text-gray-500': prayer.status === 'past',
                                    'bg-emerald-100 text-emerald-600': prayer.status === 'future'
                                }">
                                <span x-html="prayer.icon"></span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-800" x-text="prayer.name"></span>
                                <span x-show="prayer.status === 'current'"
                                    class="ml-2 text-xs bg-emerald-500 text-white px-2 py-0.5 rounded-full">Şu An</span>
                                <span x-show="prayer.status === 'next'"
                                    class="ml-2 text-xs bg-gold-400 text-white px-2 py-0.5 rounded-full">Sıradaki</span>
                            </div>
                        </div>
                        <span class="text-lg font-bold"
                            :class="{
                                'text-emerald-600': prayer.status === 'current',
                                'text-gold-600': prayer.status === 'next',
                                'text-gray-400': prayer.status === 'past',
                                'text-gray-700': prayer.status === 'future'
                            }"
                            x-text="prayer.time"></span>
                    </div>
                </template>
            </div>
        </div>

        <!-- View Toggle -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <div class="flex gap-2 mb-4">
                <button @click="viewMode = 'weekly'"
                    class="flex-1 py-2 px-4 rounded-xl font-medium transition"
                    :class="viewMode === 'weekly' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                    Haftalık
                </button>
                <button @click="viewMode = 'monthly'"
                    class="flex-1 py-2 px-4 rounded-xl font-medium transition"
                    :class="viewMode === 'monthly' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                    Aylık Takvim
                </button>
            </div>

            <!-- Weekly View -->
            <div x-show="viewMode === 'weekly'" class="overflow-x-auto">
                <div class="flex gap-2 min-w-max pb-2">
                    <template x-for="(day, index) in weeklyTimes" :key="index">
                        <div class="w-24 p-3 rounded-xl text-center transition-all"
                            :class="day.isToday ? 'bg-emerald-600 text-white shadow-lg' : 'bg-gray-50 text-gray-700'">
                            <div class="text-xs font-medium mb-1" x-text="day.dayName"></div>
                            <div class="text-xs opacity-75 mb-2" x-text="day.date"></div>
                            <div class="space-y-1 text-xs">
                                <div x-text="'İmsak: ' + day.imsak"></div>
                                <div x-text="'Güneş: ' + day.gunes"></div>
                                <div x-text="'Öğle: ' + day.ogle"></div>
                                <div x-text="'İkindi: ' + day.ikindi"></div>
                                <div x-text="'Akşam: ' + day.aksam"></div>
                                <div x-text="'Yatsı: ' + day.yatsi"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Monthly Calendar View -->
            <div x-show="viewMode === 'monthly'">
                <div class="flex items-center justify-between mb-4">
                    <button @click="prevMonth()" class="p-2 hover:bg-gray-100 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <span class="font-semibold" x-text="monthName + ' ' + year"></span>
                    <button @click="nextMonth()" class="p-2 hover:bg-gray-100 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center text-xs mb-2">
                    <template x-for="day in ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz']">
                        <div class="font-medium text-gray-500 py-1" x-text="day"></div>
                    </template>
                </div>
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="(day, index) in calendarDays" :key="index">
                        <div class="p-1 rounded-lg text-center cursor-pointer hover:bg-emerald-50 transition"
                            :class="{
                                'bg-emerald-100 font-bold text-emerald-700': day.isToday,
                                'text-gray-400': !day.currentMonth,
                                'text-gray-700': day.currentMonth && !day.isToday
                            }"
                            @click="day.currentMonth && showDayPrayers(day)">
                            <div class="text-xs" x-text="day.date"></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Add to Calendar -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Takvime Ekle
            </h3>
            <div class="flex gap-2">
                <button @click="addToCalendar('google')"
                    class="flex-1 py-2.5 px-4 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Google
                </button>
                <button @click="addToCalendar('apple')"
                    class="flex-1 py-2.5 px-4 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                    </svg>
                    Apple
                </button>
                <button @click="addToCalendar('ics')"
                    class="flex-1 py-2.5 px-4 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    İndir
                </button>
            </div>
        </div>

        <!-- Notification Settings -->
        <div class="bg-white rounded-2xl shadow-md p-4">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                Bildirim Ayarları
            </h3>
            <div class="space-y-3">
                <template x-for="prayer in notificationPrayers" :key="prayer.name">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="font-medium text-gray-700" x-text="prayer.name"></span>
                            <span class="text-sm text-gray-500" x-text="prayer.time"></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <select x-model="prayer.minutesBefore" class="text-sm border border-gray-200 rounded-lg px-2 py-1">
                                <option value="0">Eşzamanlı</option>
                                <option value="5">5 dk önce</option>
                                <option value="10">10 dk önce</option>
                                <option value="15">15 dk önce</option>
                                <option value="30">30 dk önce</option>
                            </select>
                            <button @click="prayer.enabled = !prayer.enabled"
                                class="w-12 h-6 rounded-full transition-colors duration-300"
                                :class="prayer.enabled ? 'bg-emerald-500' : 'bg-gray-300'">
                                <div class="w-5 h-5 bg-white rounded-full shadow-md transform transition-transform duration-300"
                                    :class="prayer.enabled ? 'translate-x-6' : 'translate-x-0.5'"></div>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </main>

    <script>
        function prayerTimes() {
            return {
                searchQuery: '',
                showCityList: false,
                selectedCity: null,
                calcMethod: 'diyanet',
                viewMode: 'weekly',
                todayDate: new Date().toLocaleDateString('tr-TR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }),
                todayTimes: [],
                nextPrayer: null,
                weeklyTimes: [],
                monthName: '',
                year: new Date().getFullYear(),
                currentMonth: new Date().getMonth(),
                calendarDays: [],
                filteredCities: [],
                cities: [
                    { id: 1, name: 'Adana' }, { id: 2, name: 'Adıyaman' }, { id: 3, name: 'Afyonkarahisar' },
                    { id: 4, name: 'Ağrı' }, { id: 5, name: 'Amasya' }, { id: 6, name: 'Ankara' },
                    { id: 7, name: 'Antalya' }, { id: 8, name: 'Artvin' }, { id: 9, name: 'Aydın' },
                    { id: 10, name: 'Balıkesir' }, { id: 11, name: 'Bilecik' }, { id: 12, name: 'Bingöl' },
                    { id: 13, name: 'Bitlis' }, { id: 14, name: 'Bolu' }, { id: 15, name: 'Burdur' },
                    { id: 16, name: 'Bursa' }, { id: 17, name: 'Çanakkale' }, { id: 18, name: 'Çankırı' },
                    { id: 19, name: 'Çorum' }, { id: 20, name: 'Denizli' }, { id: 21, name: 'Diyarbakır' },
                    { id: 22, name: 'Edirne' }, { id: 23, name: 'Elazığ' }, { id: 24, name: 'Erzincan' },
                    { id: 25, name: 'Erzurum' }, { id: 26, name: 'Eskişehir' }, { id: 27, name: 'Gaziantep' },
                    { id: 28, name: 'Giresun' }, { id: 29, name: 'Gümüşhane' }, { id: 30, name: 'Hakkari' },
                    { id: 31, name: 'Hatay' }, { id: 32, name: 'Isparta' }, { id: 33, name: 'Mersin' },
                    { id: 34, name: 'İstanbul' }, { id: 35, name: 'İzmir' }, { id: 36, name: 'Kars' },
                    { id: 37, name: 'Kastamonu' }, { id: 38, name: 'Kayseri' }, { id: 39, name: 'Kırklareli' },
                    { id: 40, name: 'Kırşehir' }, { id: 41, name: 'Kocaeli' }, { id: 42, name: 'Konya' },
                    { id: 43, name: 'Kütahya' }, { id: 44, name: 'Malatya' }, { id: 45, name: 'Manisa' },
                    { id: 46, name: 'Kahramanmaraş' }, { id: 47, name: 'Mardin' }, { id: 48, name: 'Muğla' },
                    { id: 49, name: 'Muş' }, { id: 50, name: 'Nevşehir' }, { id: 51, name: 'Niğde' },
                    { id: 52, name: 'Ordu' }, { id: 53, name: 'Rize' }, { id: 54, name: 'Sakarya' },
                    { id: 55, name: 'Samsun' }, { id: 56, name: 'Siirt' }, { id: 57, name: 'Sinop' },
                    { id: 58, name: 'Sivas' }, { id: 59, name: 'Tekirdağ' }, { id: 60, name: 'Tokat' },
                    { id: 61, name: 'Trabzon' }, { id: 62, name: 'Tunceli' }, { id: 63, name: 'Şanlıurfa' },
                    { id: 64, name: 'Uşak' }, { id: 65, name: 'Van' }, { id: 66, name: 'Yozgat' },
                    { id: 67, name: 'Zonguldak' }, { id: 68, name: 'Aksaray' }, { id: 69, name: 'Bayburt' },
                    { id: 70, name: 'Karaman' }, { id: 71, name: 'Kırıkkale' }, { id: 72, name: 'Batman' },
                    { id: 73, name: 'Şırnak' }, { id: 74, name: 'Bartın' }, { id: 75, name: 'Ardahan' },
                    { id: 76, name: 'Iğdır' }, { id: 77, name: 'Yalova' }, { id: 78, name: 'Karabük' },
                    { id: 79, name: 'Kilis' }, { id: 80, name: 'Osmaniye' }, { id: 81, name: 'Düzce' }
                ],
                notificationPrayers: [
                    { name: 'İmsak', time: '04:32', enabled: true, minutesBefore: '10' },
                    { name: 'Güneş', time: '06:02', enabled: true, minutesBefore: '0' },
                    { name: 'Öğle', time: '12:58', enabled: true, minutesBefore: '5' },
                    { name: 'İkindi', time: '16:48', enabled: true, minutesBefore: '5' },
                    { name: 'Akşam', time: '20:01', enabled: true, minutesBefore: '0' },
                    { name: 'Yatsı', time: '21:24', enabled: true, minutesBefore: '10' }
                ],

                init() {
                    this.fetchPrayerTimes();
                    this.generateCalendar();
                    this.calculateWeeklyTimes();
                },

                filterCities() {
                    if (this.searchQuery.length > 0) {
                        this.filteredCities = this.cities.filter(c =>
                            c.name.toLowerCase().includes(this.searchQuery.toLowerCase())
                        );
                        this.showCityList = true;
                    } else {
                        this.showCityList = false;
                    }
                },

                selectCity(city) {
                    this.selectedCity = city;
                    this.searchQuery = city.name;
                    this.showCityList = false;
                    this.fetchPrayerTimes();
                },

                getGPSLocation() {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(
                            (position) => {
                                alert('Konumunuz alındı: ' + position.coords.latitude + ', ' + position.coords.longitude);
                            },
                            () => {
                                alert('Konum alınamadı. Lütfen konum iznini kontrol edin.');
                            }
                        );
                    }
                },

                fetchPrayerTimes() {
                    const times = ['04:32', '06:02', '12:58', '16:48', '20:01', '21:24'];
                    const names = ['İmsak', 'Güneş', 'Öğle', 'İkindi', 'Akşam', 'Yatsı'];
                    const icons = [
                        '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>',
                        '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
                        '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
                        '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
                        '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>',
                        '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>'
                    ];

                    const now = new Date();
                    const currentMinutes = now.getHours() * 60 + now.getMinutes();

                    this.todayTimes = times.map((time, i) => {
                        const [h, m] = time.split(':').map(Number);
                        const prayerMinutes = h * 60 + m;
                        let status = 'future';
                        if (prayerMinutes < currentMinutes) status = 'past';
                        else if (prayerMinutes === currentMinutes) status = 'current';
                        return { name: names[i], time, status: status, icon: icons[i] };
                    });

                    const futurePrayers = this.todayTimes.filter(p => p.status === 'future' || p.status === 'current');
                    this.nextPrayer = futurePrayers.length > 0 ? futurePrayers.find(p => p.status === 'future') || futurePrayers[0] : null;
                },

                calculateWeeklyTimes() {
                    const days = ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];
                    const times = ['04:32', '06:02', '12:58', '16:48', '20:01', '21:24'];
                    const today = new Date();

                    this.weeklyTimes = days.map((day, i) => {
                        const date = new Date(today);
                        date.setDate(today.getDate() + i);
                        return {
                            dayName: day,
                            date: date.getDate() + '/' + (date.getMonth() + 1),
                            isToday: i === 0,
                            imsak: times[0], gunes: times[1], ogle: times[2],
                            ikindi: times[3], aksam: times[4], yatsi: times[5]
                        };
                    });
                },

                generateCalendar() {
                    const months = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran',
                        'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
                    this.monthName = months[this.currentMonth];

                    const firstDay = new Date(this.year, this.currentMonth, 1).getDay();
                    const daysInMonth = new Date(this.year, this.currentMonth + 1, 0).getDate();
                    const today = new Date();

                    this.calendarDays = [];
                    const startDay = firstDay === 0 ? 6 : firstDay - 1;
                    for (let i = 0; i < startDay; i++) {
                        this.calendarDays.push({ date: '', currentMonth: false, isToday: false });
                    }
                    for (let i = 1; i <= daysInMonth; i++) {
                        this.calendarDays.push({
                            date: i,
                            currentMonth: true,
                            isToday: today.getDate() === i && today.getMonth() === this.currentMonth && today.getFullYear() === this.year
                        });
                    }
                },

                prevMonth() {
                    if (this.currentMonth === 0) { this.currentMonth = 11; this.year--; }
                    else this.currentMonth--;
                    this.generateCalendar();
                },

                nextMonth() {
                    if (this.currentMonth === 11) { this.currentMonth = 0; this.year++; }
                    else this.currentMonth++;
                    this.generateCalendar();
                },

                showDayPrayers(day) {
                    alert(day.date + ' tarihli namaz vakitleri görüntülenecek');
                },

                addToCalendar(type) {
                    alert(type + ' takvimine eklenecek');
                }
            };
        }
    </script>
</div>
