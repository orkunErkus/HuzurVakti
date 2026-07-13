<div class="min-h-screen bg-gradient-to-b from-emerald-900 via-emerald-800 to-emerald-950" x-data="qiblaApp()" x-init="init()">
    <!-- Header -->
    <div class="px-4 pt-6 pb-4">
        <div class="max-w-lg mx-auto flex items-center justify-between">
            <a href="/" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-white">Kıble Pusulası</h1>
            <div class="w-10"></div>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 pb-8">
        <!-- Compass Container -->
        <div class="relative flex items-center justify-center mb-8">
            <div class="absolute w-80 h-80 rounded-full bg-emerald-400/10 blur-3xl"></div>
            <div class="relative w-72 h-72">
                <div class="absolute inset-0 rounded-full border-4 border-white/20 bg-white/5 backdrop-blur-sm"></div>
                <div class="absolute inset-0">
                    <div class="absolute top-2 left-1/2 -translate-x-1/2 -translate-y-1">
                        <div class="w-0 h-0 border-l-[8px] border-r-[8px] border-b-[12px] border-l-transparent border-r-transparent border-b-red-500"></div>
                        <span class="text-red-400 text-xs font-bold mt-1 block text-center">K</span>
                    </div>
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 translate-y-1">
                        <span class="text-white/60 text-xs font-bold mb-1 block text-center">G</span>
                        <div class="w-0 h-0 border-l-[8px] border-r-[8px] border-t-[12px] border-l-transparent border-r-transparent border-t-white/40"></div>
                    </div>
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 translate-x-1">
                        <span class="text-white/60 text-xs font-bold">D</span>
                    </div>
                    <div class="absolute left-2 top-1/2 -translate-y-1/2 -translate-x-1">
                        <span class="text-white/60 text-xs font-bold">B</span>
                    </div>
                </div>
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 300 300">
                    <template x-for="i in 60" :key="i">
                        <line
                            :x1="150 + 130 * Math.cos((i * 6 - 90) * Math.PI / 180)"
                            :y1="150 + 130 * Math.sin((i * 6 - 90) * Math.PI / 180)"
                            :x2="150 + (i % 5 === 0 ? 120 : 125) * Math.cos((i * 6 - 90) * Math.PI / 180)"
                            :y2="150 + (i % 5 === 0 ? 120 : 125) * Math.sin((i * 6 - 90) * Math.PI / 180)"
                            :stroke="i % 5 === 0 ? 'rgba(255,255,255,0.6)' : 'rgba(255,255,255,0.2)'"
                            :stroke-width="i % 5 === 0 ? 2 : 1"
                        />
                    </template>
                </svg>
                <div class="absolute inset-0 transition-transform duration-300" :style="`transform: rotate(${qiblaDirection - currentHeading}deg)`">
                    <div class="absolute top-6 left-1/2 -translate-x-1/2">
                        <div class="flex flex-col items-center">
                            <div class="w-0 h-0 border-l-[10px] border-r-[10px] border-b-[16px] border-l-transparent border-r-transparent border-b-yellow-400 drop-shadow-lg"></div>
                            <div class="w-1 h-8 bg-gradient-to-b from-yellow-400 to-yellow-600 rounded-full mt-1"></div>
                        </div>
                    </div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2L2 7v10l10 5 10-5V7L12 2zm0 2.18l6 3v7.64l-6 3-6-3V7.18l6-3z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="absolute inset-0 transition-transform duration-150" :style="`transform: rotate(${-currentHeading}deg)`">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <div class="w-1.5 h-28 bg-gradient-to-b from-red-500 via-white to-blue-500 rounded-full origin-bottom" style="transform: rotate(180deg) translateX(-50%);"></div>
                    </div>
                </div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-4 h-4 bg-white rounded-full shadow-lg border-2 border-emerald-600"></div>
            </div>
        </div>

        <!-- Degree Display -->
        <div class="text-center mb-6">
            <div class="inline-block bg-white/10 backdrop-blur-sm rounded-2xl px-8 py-4">
                <div class="text-4xl font-bold text-white mb-1" x-text="`${Math.round(qiblaDirection)}°`"></div>
                <div class="text-emerald-200 text-sm">Kıble Yönü</div>
            </div>
        </div>

        <!-- Direction Text -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2" :class="isAligned ? 'bg-emerald-500/30' : ''">
                <div class="w-2 h-2 rounded-full" :class="isAligned ? 'bg-emerald-400 animate-pulse' : 'bg-yellow-400'"></div>
                <span class="text-white text-sm font-medium" x-text="getDirectionText()"></span>
            </div>
        </div>

        <!-- Location Info -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 mb-4">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <div class="text-white font-semibold text-sm">Konum Bilgisi</div>
                    <div class="text-emerald-200 text-xs" x-text="locationText"></div>
                </div>
                <div class="px-2 py-1 rounded-full text-xs font-semibold" :class="gpsActive ? 'bg-emerald-500/30 text-emerald-300' : 'bg-red-500/30 text-red-300'" x-text="gpsActive ? 'GPS Aktif' : 'GPS Pasif'"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white/5 rounded-xl p-3">
                    <div class="text-emerald-300 text-xs mb-1">Enlem</div>
                    <div class="text-white font-mono text-sm" x-text="latitude ? latitude.toFixed(6) : '--'"></div>
                </div>
                <div class="bg-white/5 rounded-xl p-3">
                    <div class="text-emerald-300 text-xs mb-1">Boylam</div>
                    <div class="text-white font-mono text-sm" x-text="longitude ? longitude.toFixed(6) : '--'"></div>
                </div>
            </div>
        </div>

        <!-- Tips -->
        <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-4">
            <h4 class="text-white font-semibold text-sm mb-3">Nasıl Kullanılır</h4>
            <ul class="space-y-2">
                <li class="flex items-start gap-2">
                    <div class="w-5 h-5 bg-emerald-500/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-emerald-300 text-xs font-bold">1</span>
                    </div>
                    <span class="text-emerald-100 text-xs">Telefonunuzu düz bir yüzeye koyun</span>
                </li>
                <li class="flex items-start gap-2">
                    <div class="w-5 h-5 bg-emerald-500/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-emerald-300 text-xs font-bold">2</span>
                    </div>
                    <span class="text-emerald-100 text-xs">Altın renkli ok Kabe yönünü gösterir</span>
                </li>
                <li class="flex items-start gap-2">
                    <div class="w-5 h-5 bg-emerald-500/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-emerald-300 text-xs font-bold">3</span>
                    </div>
                    <span class="text-emerald-100 text-xs">Telefonunuzu döndürerek kıble yönünü bulun</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
function qiblaApp() {
    return {
        qiblaDirection: <?php echo e($qiblaDirection ?? 142); ?>,
        currentHeading: 0,
        latitude: null,
        longitude: null,
        gpsActive: false,
        needsCalibration: false,
        locationText: 'Konum alınıyor...',

        init() {
            this.getLocation();
            this.startCompass();
        },

        getLocation() {
            if (!navigator.geolocation) {
                this.locationText = 'Konum desteği bulunamadı';
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    this.latitude = position.coords.latitude;
                    this.longitude = position.coords.longitude;
                    this.gpsActive = true;
                    this.locationText = `${this.latitude.toFixed(4)}°N, ${this.longitude.toFixed(4)}°E`;
                    this.calculateQibla();
                },
                (error) => {
                    this.gpsActive = false;
                    this.locationText = 'Konum alınamadı - Lütfen izin verin';
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
            );
        },

        startCompass() {
            if ('DeviceOrientationEvent' in window) {
                if (typeof DeviceOrientationEvent.requestPermission === 'function') {
                    DeviceOrientationEvent.requestPermission()
                        .then(permission => {
                            if (permission === 'granted') {
                                window.addEventListener('deviceorientation', (e) => this.handleOrientation(e));
                            }
                        })
                        .catch(console.error);
                } else {
                    window.addEventListener('deviceorientation', (e) => this.handleOrientation(e));
                }
            } else {
                this.simulateCompass();
            }
        },

        handleOrientation(event) {
            let heading = 0;
            if (event.webkitCompassHeading) {
                heading = event.webkitCompassHeading;
            } else if (event.alpha) {
                heading = 360 - event.alpha;
            }
            this.currentHeading = heading;
        },

        simulateCompass() {
            let angle = 0;
            setInterval(() => {
                angle += 0.5;
                this.currentHeading = angle % 360;
            }, 50);
        },

        calculateQibla() {
            if (!this.latitude || !this.longitude) return;
            const kaabaLat = 21.4225;
            const kaabaLng = 39.8262;
            const lat1 = this.latitude * Math.PI / 180;
            const lat2 = kaabaLat * Math.PI / 180;
            const dLng = (kaabaLng - this.longitude) * Math.PI / 180;
            const y = Math.sin(dLng);
            const x = Math.cos(lat1) * Math.tan(lat2) - Math.sin(lat1) * Math.cos(dLng);
            let bearing = Math.atan2(y, x) * 180 / Math.PI;
            if (bearing < 0) bearing += 360;
            this.qiblaDirection = bearing;
        },

        getDirectionText() {
            const diff = Math.abs(this.qiblaDirection - this.currentHeading);
            const normalizedDiff = diff > 180 ? 360 - diff : diff;
            if (normalizedDiff < 5) {
                return 'Kıble yönündesiniz!';
            } else if (this.qiblaDirection > this.currentHeading) {
                return 'Sağınıza dönün';
            } else {
                return 'Solenize dönün';
            }
        },

        get isAligned() {
            const diff = Math.abs(this.qiblaDirection - this.currentHeading);
            const normalizedDiff = diff > 180 ? 360 - diff : diff;
            return normalizedDiff < 5;
        }
    };
}
</script>
