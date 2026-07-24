<?php $hideNav = true; ?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-24" x-data="locationApp()">

    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="/profil" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('location_settings'); ?></h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-medium text-gray-800 dark:text-white text-sm block"><?php echo __('auto_location'); ?></span>
                        <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo __('location'); ?></span>
                    </div>
                </div>
                <label class="relative inline-flex cursor-pointer">
                    <input type="checkbox" class="sr-only peer"
                           <?php echo ($settings['auto_location'] ?? 0) ? 'checked' : ''; ?>
                           @change="toggleAutoLocation($event.target.checked)">
                    <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-4">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('city'); ?></label>
            <select x-model="selectedKey" @change="onProvinceChange()"
                class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500 outline-none">
                <option value=""><?php echo __('city'); ?>...</option>
                <template x-for="p in provinceList" :key="p.key">
                    <option :value="p.key" x-text="p.name"></option>
                </template>
            </select>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-4"
             x-show="selectedKey" x-transition>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('district'); ?></label>
            <select x-model="selectedDistrict" @change="saved = false"
                class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500 outline-none">
                <option value=""><?php echo __('district'); ?>...</option>
                <template x-for="d in districtList" :key="d">
                    <option :value="d" x-text="d"></option>
                </template>
            </select>
        </div>

        <div x-show="selectedKey && selectedDistrict" x-transition
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-4">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('location'); ?></label>
            <div class="flex items-center gap-3 p-3 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl border border-emerald-200 dark:border-emerald-800">
                <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/40 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <span class="font-bold text-emerald-800 dark:text-emerald-200 text-sm" x-text="getName(selectedKey)"></span>
                    <span class="text-emerald-600 dark:text-emerald-400 text-sm" x-text="' / ' + selectedDistrict"></span>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <button type="button" @click="getGPSLocation()"
                class="w-full bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40 text-blue-700 dark:text-blue-300 py-3 rounded-xl font-semibold text-sm transition-colors flex items-center justify-center gap-2 border border-blue-200 dark:border-blue-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                GPS
            </button>
        </div>

        <button type="button" @click="saveLocation()"
            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-bold text-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            :disabled="!selectedKey || !selectedDistrict || saving">
            <span x-show="!saving"><?php echo __('save'); ?></span>
            <span x-show="saving" class="flex items-center justify-center gap-2">
                <div class="animate-spin rounded-full h-4 w-4 border-2 border-white/30 border-t-white"></div>
                <?php echo __('loading'); ?>
            </span>
        </button>

        <div x-show="saved" x-transition
            class="mt-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl p-4 text-center">
            <div class="flex items-center justify-center gap-2 text-emerald-700 dark:text-emerald-300 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <?php echo __('location_saved'); ?>
            </div>
        </div>
    </div>
</div>

<script>
function toAsciiKey(str) {
    return (str || '').replace(/İ/g,'I').replace(/ı/g,'I').replace(/Ş/g,'S').replace(/ş/g,'S').replace(/Ç/g,'C').replace(/ç/g,'C').replace(/Ö/g,'O').replace(/ö/g,'O').replace(/Ü/g,'U').replace(/ü/g,'U').replace(/Ğ/g,'G').replace(/ğ/g,'G').toUpperCase();
}

function locationApp() {
    return {
        provinceList: [],
        districtList: [],
        selectedKey: '',
        selectedDistrict: '',
        saving: false,
        saved: false,

        async init() {
            try {
                const res = await fetch('/data/turkey-locations.json');
                const data = await res.json();
                this.provinceList = Object.keys(data).map(k => ({
                    key: k,
                    name: data[k].name,
                    districts: data[k].districts
                })).sort((a, b) => a.name.localeCompare(b.name, 'tr'));
            } catch (e) {}

            const saved = localStorage.getItem('huzur_location');
            if (saved) {
                try {
                    const loc = JSON.parse(saved);
                    this.selectedKey = loc.key || '';
                    this.selectedDistrict = loc.district || '';
                    if (this.selectedKey) {
                        const found = this.provinceList.find(p => p.key === this.selectedKey);
                        if (found) this.districtList = found.districts;
                    }
                } catch (e) {}
            }
        },

        getName(key) {
            const p = this.provinceList.find(p => p.key === key);
            return p ? p.name : key;
        },

        onProvinceChange() {
            this.selectedDistrict = '';
            this.saved = false;
            const found = this.provinceList.find(p => p.key === this.selectedKey);
            this.districtList = found ? found.districts : [];
        },

        getGPSLocation() {
            if (!navigator.geolocation) { alert('Konum desteği bulunamadı.'); return; }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    fetch('/api/v1/diyanet/search?q=' + encodeURIComponent(pos.coords.latitude + ',' + pos.coords.longitude))
                        .then(r => r.json())
                        .then(data => {
                            if (data.data && data.data.length > 0) {
                                const loc = data.data[0];
                                const key = toAsciiKey(loc.city);
                                const found = this.provinceList.find(p => p.key === key);
                                if (found) {
                                    this.selectedKey = key;
                                    this.districtList = found.districts;
                                    this.selectedDistrict = loc.region || '';
                                }
                            }
                        })
                        .catch(() => alert('Konum aranamadı.'));
                },
                () => alert('Konum izni reddedildi.')
            );
        },

        async saveLocation() {
            if (!this.selectedKey || !this.selectedDistrict) return;
            this.saving = true;
            this.saved = false;

            let locationId = 0;
            try {
                const name = this.getName(this.selectedKey);
                const searchRes = await fetch('/api/v1/diyanet/search?q=' + encodeURIComponent(name + ' ' + this.selectedDistrict));
                const searchData = await searchRes.json();
                if (searchData.data && searchData.data.length > 0) {
                    const matched = searchData.data.find(d =>
                        toAsciiKey(d.city) === this.selectedKey
                    );
                    if (matched) locationId = matched.id;
                }
            } catch (e) {}

            if (!locationId) { this.saving = false; alert('Konum ID bulunamadı.'); return; }

            const saveData = {
                key: this.selectedKey,
                name: this.getName(this.selectedKey),
                district: this.selectedDistrict,
                id: locationId
            };
            localStorage.setItem('huzur_location', JSON.stringify(saveData));

            fetch('/api/v1/profile/location', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ city: this.getName(this.selectedKey), district: this.selectedDistrict })
            }).then(() => {
                this.saving = false;
                this.saved = true;
                setTimeout(() => { this.saved = false; }, 3000);
            }).catch(() => {
                this.saving = false;
                alert('Kayıt sırasında bir hata oluştu.');
            });
        }
    };
}
</script>
