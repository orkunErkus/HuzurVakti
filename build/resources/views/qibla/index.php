<div class="min-h-screen bg-gradient-to-b from-emerald-900 via-emerald-800 to-emerald-950" x-data="qiblaApp()">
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
        <div class="relative flex items-center justify-center mb-8">
            <div class="absolute w-80 h-80 rounded-full bg-emerald-400/10 blur-3xl"></div>
            <div class="relative w-72 h-72">
                <div class="absolute inset-0 rounded-full border-4 border-white/20 bg-white/5 backdrop-blur-sm"></div>
                <div class="absolute inset-0" :style="`transform: rotate(${-currentHeading}deg)`">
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
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 300 300" x-html="degreeMarks"></svg>
                    <div class="absolute inset-0" :style="`transform: rotate(${qiblaDirection}deg)`">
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
                </div>
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-0.5 h-4 bg-white/80 rounded-full"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-4 h-4 bg-white rounded-full shadow-lg border-2 border-emerald-600"></div>
            </div>
        </div>

        <div class="text-center mb-6">
            <div class="inline-block bg-white/10 backdrop-blur-sm rounded-2xl px-8 py-4">
                <div class="text-4xl font-bold text-white mb-1" x-text="`${Math.round(qiblaDirection)}°`"></div>
                <div class="text-emerald-200 text-sm">Kıble Yönü (Coğrafi Kuzey)</div>
            </div>
        </div>

        <!-- Direction Indicator -->
        <div class="text-center mb-6 min-h-[80px] flex items-center justify-center">
            <div x-show="needsCalibration">
                <span class="text-yellow-300/80 text-sm font-medium">Telefonu 8 şeklinde hareket ettirerek kalibre edin</span>
            </div>
            <div x-show="!needsCalibration && turnDirection === 'right'" class="flex flex-col items-center gap-1 animate-pulse">
                <svg class="w-14 h-14 text-yellow-400 drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6-6-6z"/>
                </svg>
                <span class="text-yellow-300 text-base font-bold tracking-wide">Sağa dönün</span>
            </div>
            <div x-show="!needsCalibration && turnDirection === 'left'" class="flex flex-col items-center gap-1 animate-pulse">
                <svg class="w-14 h-14 text-yellow-400 drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M14 6l-6 6 6 6 1.41-1.41L10.83 12l4.58-4.59L14 6z"/>
                </svg>
                <span class="text-yellow-300 text-base font-bold tracking-wide">Sola dönün</span>
            </div>
            <div x-show="!needsCalibration && turnDirection === 'aligned'" class="flex flex-col items-center gap-1">
                <div class="w-14 h-14 rounded-full bg-emerald-500/25 flex items-center justify-center">
                    <svg class="w-10 h-10 text-emerald-400 drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L2 7v10l10 5 10-5V7L12 2zm0 2.18l6 3v7.64l-6 3-6-3V7.18l6-3z"/>
                    </svg>
                </div>
                <span class="text-emerald-300 text-base font-bold tracking-wide">Kıble yönündesiniz!</span>
            </div>
        </div>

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
            <div class="mt-2 flex items-center gap-2">
                <div class="w-2 h-2 rounded-full" :class="orientationType === 'absolute' ? 'bg-emerald-400' : 'bg-yellow-400'"></div>
                <span class="text-xs" :class="orientationType === 'absolute' ? 'text-emerald-300' : 'text-yellow-300'" x-text="orientationType === 'absolute' ? 'Mutlak yön (Coğrafi Kuzey)' : 'Manyetik Kuzey (düzeltme uygulanıyor)'"></span>
            </div>
        </div>

        <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-4">
            <h4 class="text-white font-semibold text-sm mb-3">Nasıl Kullanılır</h4>
            <ul class="space-y-2">
                <li class="flex items-start gap-2">
                    <div class="w-5 h-5 bg-emerald-500/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-emerald-300 text-xs font-bold">1</span>
                    </div>
                    <span class="text-emerald-100 text-xs">Telefonunuzu düz bir yüzeye koyun ve 8 çizerek kalibre edin</span>
                </li>
                <li class="flex items-start gap-2">
                    <div class="w-5 h-5 bg-emerald-500/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-emerald-300 text-xs font-bold">2</span>
                    </div>
                    <span class="text-emerald-100 text-xs">Altın renkli ok Kabe yönünü (coğrafi kuzeye göre) gösterir</span>
                </li>
                <li class="flex items-start gap-2">
                    <div class="w-5 h-5 bg-emerald-500/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-emerald-300 text-xs font-bold">3</span>
                    </div>
                    <span class="text-emerald-100 text-xs">Telefonunuzu altın ok sıfırlanana kadar döndürün</span>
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
        needsCalibration: true,
        calibrationComplete: false,
        locationText: 'Konum alınıyor...',
        compassAccuracy: 'low',
        orientationType: 'unknown',
        hasAbsoluteOrientation: false,
        headingFilter: [],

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
                    this.fetchDeclination();
                },
                (error) => {
                    this.gpsActive = false;
                    if (error.code === 1) {
                        this.locationText = 'Konum izni verilmedi - Ayarlardan açın';
                    } else {
                        this.locationText = 'Konum alınamadı';
                    }
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 60000 }
            );
            navigator.geolocation.watchPosition(
                (position) => {
                    this.latitude = position.coords.latitude;
                    this.longitude = position.coords.longitude;
                    if (!this.gpsActive) {
                        this.gpsActive = true;
                        this.locationText = `${this.latitude.toFixed(4)}°N, ${this.longitude.toFixed(4)}°E`;
                        this.calculateQibla();
                        this.fetchDeclination();
                    }
                },
                null,
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 30000 }
            );
        },

        fetchDeclination() {
            if (!this.latitude || !this.longitude) return;
            const latR = this.latitude * Math.PI / 180;
            const lonR = this.longitude * Math.PI / 180;
            const gpLat = 80.3 * Math.PI / 180;
            const gpLon = 107.1 * Math.PI / 180;
            const dLng = gpLon - lonR;
            const yD = Math.sin(dLng);
            const xD = Math.cos(latR) * Math.tan(gpLat) - Math.sin(latR) * Math.cos(dLng);
            this.magneticDeclination = Math.atan2(yD, xD) * 180 / Math.PI + (2026.5 - 2025.0) * 0.08;
            fetch(`/kible/sapma?lat=${this.latitude}&lon=${this.longitude}`)
                .then(r => r.json())
                .then(d => {
                    if (d.result && d.result[0]) this.magneticDeclination = d.result[0].declination;
                })
                .catch(() => {});
        },

        magneticDeclination: 0,
        degreeMarks: '',
        lastDirectionText: '',
        lastBeepTime: 0,
        alignedBeeped: false,
        audioCtx: null,

        init() {
            this.generateDegreeMarks();
            this.getLocation();
            this.startCompass();
        },

        generateDegreeMarks() {
            let svg = '';
            for (let i = 1; i <= 60; i++) {
                const angle = (i * 6 - 90) * Math.PI / 180;
                const x1 = 150 + 130 * Math.cos(angle);
                const y1 = 150 + 130 * Math.sin(angle);
                const r = i % 5 === 0 ? 120 : 125;
                const x2 = 150 + r * Math.cos(angle);
                const y2 = 150 + r * Math.sin(angle);
                const stroke = i % 5 === 0 ? 'rgba(255,255,255,0.6)' : 'rgba(255,255,255,0.2)';
                const sw = i % 5 === 0 ? 2 : 1;
                svg += `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="${stroke}" stroke-width="${sw}"/>`;
            }
            this.degreeMarks = svg;
        },

        startCompass() {
            this.needsCalibration = true;
            this.calibrationComplete = false;
            this.hasAbsoluteOrientation = false;

            if (!('DeviceOrientationEvent' in window)) {
                this.needsCalibration = false;
                this.locationText = 'Cihaz pusula desteklemiyor';
                return;
            }

            const onAbsolute = (e) => { this.hasAbsoluteOrientation = true; this.handleOrientation(e); };
            const onRelative = (e) => { if (!this.hasAbsoluteOrientation) this.handleOrientation(e); };
            const addListeners = () => {
                try { window.addEventListener('deviceorientationabsolute', onAbsolute, { capture: true }); } catch (e) {}
                window.addEventListener('deviceorientation', onRelative);
            };

            if (typeof DeviceOrientationEvent.requestPermission === 'function') {
                DeviceOrientationEvent.requestPermission()
                    .then(p => { if (p === 'granted') addListeners(); else { this.needsCalibration = false; this.locationText = 'Pusula izni reddedildi'; } })
                    .catch(() => { this.needsCalibration = false; this.locationText = 'Pusula izni alınamadı'; });
            } else {
                addListeners();
                setTimeout(() => {
                    if (!this.calibrationComplete && Math.abs(this.currentHeading) < 0.5) this.needsCalibration = true;
                }, 5000);
            }
        },

        handleOrientation(event) {
            let heading = null;
            let absolute = false;

            if (event.webkitCompassHeading !== undefined && event.webkitCompassHeading !== null) {
                heading = event.webkitCompassHeading;
                absolute = false;
                this.compassAccuracy = 'high';
                this.orientationType = 'magnetic';
            } else if (event.absolute === true && event.alpha != null) {
                heading = event.alpha;
                absolute = true;
                this.compassAccuracy = 'high';
                this.orientationType = 'absolute';
            } else if (event.alpha != null && !this.hasAbsoluteOrientation) {
                heading = event.alpha;
                absolute = false;
                this.compassAccuracy = 'low';
                this.orientationType = 'magnetic';
            }

            if (heading === null) return;

            heading = ((heading % 360) + 360) % 360;

            if (!absolute && this.magneticDeclination !== 0) {
                heading = ((heading + this.magneticDeclination) % 360 + 360) % 360;
            }

            this.headingFilter.push(heading);
            if (this.headingFilter.length > 5) {
                this.headingFilter.shift();
            }
            let sinSum = 0, cosSum = 0;
            for (const h of this.headingFilter) {
                sinSum += Math.sin(h * Math.PI / 180);
                cosSum += Math.cos(h * Math.PI / 180);
            }
            this.currentHeading = (Math.atan2(sinSum, cosSum) * 180 / Math.PI + 360) % 360;

            if (!this.calibrationComplete && heading > 0.1) {
                this.calibrationComplete = true;
                this.needsCalibration = false;
            }

            this.triggerTurnSignal();
        },

        triggerTurnSignal() {
            const dir = this.turnDirection;
            if (dir === 'calibrate') { this.alignedBeeped = false; return; }
            const now = Date.now();
            if (now - this.lastBeepTime < 2500) return;
            if (dir === 'aligned') {
                if (this.alignedBeeped) return;
                this.alignedBeeped = true;
            } else {
                this.alignedBeeped = false;
            }
            this.lastDirectionText = dir;
            this.lastBeepTime = now;
            try { if (navigator.vibrate) navigator.vibrate(dir === 'aligned' ? 120 : 60); } catch (e) {}
            try {
                if (!this.audioCtx) this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (this.audioCtx.state === 'suspended') this.audioCtx.resume();
                const osc = this.audioCtx.createOscillator();
                const gain = this.audioCtx.createGain();
                osc.connect(gain);
                gain.connect(this.audioCtx.destination);
                osc.frequency.value = dir === 'aligned' ? 1200 : 660;
                osc.type = dir === 'aligned' ? 'sine' : 'triangle';
                gain.gain.setValueAtTime(0.12, this.audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, this.audioCtx.currentTime + 0.12);
                osc.start(this.audioCtx.currentTime);
                osc.stop(this.audioCtx.currentTime + 0.12);
            } catch (e) {}
        },

        get turnDirection() {
            if (this.needsCalibration) return 'calibrate';
            const diff = Math.abs(this.qiblaDirection - this.currentHeading);
            const normalizedDiff = diff > 180 ? 360 - diff : diff;
            if (normalizedDiff < 5) return 'aligned';
            return (this.qiblaDirection - this.currentHeading + 360) % 360 < 180 ? 'right' : 'left';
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
            if (this.needsCalibration) {
                return 'Telefonu 8 şeklinde hareket ettirerek kalibre edin';
            }
            const diff = Math.abs(this.qiblaDirection - this.currentHeading);
            const normalizedDiff = diff > 180 ? 360 - diff : diff;
            if (normalizedDiff < 5) {
                return 'Kıble yönündesiniz!';
            } else if ((this.qiblaDirection - this.currentHeading + 360) % 360 < 180) {
                return 'Sağınıza dönün';
            } else {
                return 'Solunuza dönün';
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
