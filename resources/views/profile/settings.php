<?php
/**
 * Profil Ayarları Sayfası
 * @var array $user
 * @var array $settings
 * @var array $cities
 * @var array $calculationMethods
 * @var array $adhanSounds
 */
?>

<?php $__env->startSection('title', 'Ayarlar'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-24" x-data="settingsApp()" x-init="init()">

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="<?php echo e(route('profile.index')); ?>" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white">Ayarlar</h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">

        <!-- Tema -->
        <section class="mb-8">
            <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Görünüm</h2>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 dark:text-white text-sm">Karanlık Tema</span>
                    </div>
                    <button
                        @click="toggleTheme()"
                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors"
                        :class="settings.theme === 'dark' ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-600'"
                    >
                        <span
                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-sm"
                            :class="settings.theme === 'dark' ? 'translate-x-6' : 'translate-x-1'"
                        ></span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Dil -->
        <section class="mb-8">
            <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Dil</h2>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <template x-for="lang in languages" :key="lang.code">
                    <button
                        @click="settings.language = lang.code"
                        class="w-full flex items-center justify-between p-4 border-b border-gray-100 dark:border-gray-700 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors"
                        :class="settings.language === lang.code ? 'bg-emerald-50 dark:bg-emerald-900/20' : ''"
                    >
                        <div class="flex items-center gap-3">
                            <span class="text-xl" x-text="lang.flag"></span>
                            <span class="font-medium text-gray-800 dark:text-white text-sm" x-text="lang.name"></span>
                        </div>
                        <div
                            x-show="settings.language === lang.code"
                            class="w-6 h-6 bg-emerald-600 rounded-full flex items-center justify-center"
                        >
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </button>
                </template>
            </div>
        </section>

        <!-- Yazı Boyutu -->
        <section class="mb-8">
            <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Yazı Boyutu</h2>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Küçük</span>
                    <span class="text-sm font-semibold text-emerald-600 dark:text-emerald-400" x-text="getFontSizeLabel()"></span>
                    <span class="text-sm text-gray-600 dark:text-gray-400">Büyük</span>
                </div>
                <input
                    type="range"
                    min="12"
                    max="24"
                    step="2"
                    x-model="settings.font_size"
                    class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-emerald-600"
                />
                <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <p class="text-gray-800 dark:text-white" :style="`font-size: ${settings.font_size}px`">
                        Bismillahirrahmanirrahim. Elif Lam Mim.
                    </p>
                </div>
            </div>
        </section>

        <!-- Bildirimler -->
        <section class="mb-8">
            <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Bildirimler</h2>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">

                <!-- Namaz Vakitleri Bildirimi -->
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm block">Namaz Vakitleri</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Vakitlerden haberdar olun</span>
                        </div>
                    </div>
                    <button
                        @click="settings.notifications.prayer = !settings.notifications.prayer"
                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors"
                        :class="settings.notifications.prayer ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-600'"
                    >
                        <span
                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-sm"
                            :class="settings.notifications.prayer ? 'translate-x-6' : 'translate-x-1'"
                        ></span>
                    </button>
                </div>

                <!-- Hatim Hatırlatıcı -->
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm block">Hatim Hatırlatıcı</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Günlük okuma hatırlatması</span>
                        </div>
                    </div>
                    <button
                        @click="settings.notifications.hatim = !settings.notifications.hatim"
                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors"
                        :class="settings.notifications.hatim ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-600'"
                    >
                        <span
                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-sm"
                            :class="settings.notifications.hatim ? 'translate-x-6' : 'translate-x-1'"
                        ></span>
                    </button>
                </div>

                <!-- Dua Bildirimleri -->
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm block">Dua Bildirimleri</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 "Güzel dua ve mesajlar</span>
                        </div>
                    </div>
                    <button
                        @click="settings.notifications.dua = !settings.notifications.dua"
                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors"
                        :class="settings.notifications.dua ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-600'"
                    >
                        <span
                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-sm"
                            :class="settings.notifications.dua ? 'translate-x-6' : 'translate-x-1'"
                        ></span>
                    </button>
                </div>

                <!-- Günün Hadisi -->
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm block">Günün Hadisi</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Her gün bir hadis</span>
                        </div>
                    </div>
                    <button
                        @click="settings.notifications.hadith = !settings.notifications.hadith"
                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors"
                        :class="settings.notifications.hadith ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-600'"
                    >
                        <span
                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-sm"
                            :class="settings.notifications.hadith ? 'translate-x-6' : 'translate-x-1'"
                        ></span>
                    </button>
                </div>

            </div>
        </section>

        <!-- Namaz Ayarları -->
        <section class="mb-8">
            <h2 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Namaz Ayarları</h2>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 space-y-4">

                <!-- Şehir Seçimi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Şehir</label>
                    <select
                        x-model="settings.city"
                        @change="loadDistricts()"
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"
                    >
                        <option value="">Şehir seçin</option>
                        <?php foreach($cities ?? [] as $city): ?>
                            <option value="<?php echo e($city['id']); ?>"><?php echo e($city['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- İlçe Seçimi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">İlçe</label>
                    <select
                        x-model="settings.district"
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"
                    >
                        <option value="">İlçe seçin</option>
                        <template x-for="district in districts" :key="district.id">
                            <option :value="district.id" x-text="district.name"></option>
                        </template>
                    </select>
                </div>

                <!-- Hesaplama Yöntemi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Hesaplama Yöntemi</label>
                    <select
                        x-model="settings.calculation_method"
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"
                    >
                        <option value="diyanet">Diyanet İşleri Başkanlığı</option>
                        <option value="isna">Islamic Society of North America</option>
                        <option value="mwl">Muslim World League</option>
                        <option value="egypt">Egyptian General Authority</option>
                        <option value="karachi">University of Islamic Sciences, Karachi</option>
                    </select>
                </div>

                <!-- Ezan Sesi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Ezan Sesi</label>
                    <div class="space-y-2">
                        <template x-for="sound in adhanSounds" :key="sound.id">
                            <button
                                @click="settings.adhan_sound = sound.id; playSound(sound.id)"
                                class="w-full flex items-center justify-between p-3 rounded-xl transition-colors"
                                :class="settings.adhan_sound === sound.id ? 'bg-emerald-100 dark:bg-emerald-900/30 border-2 border-emerald-500' : 'bg-gray-100 dark:bg-gray-700 border-2 border-transparent'"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full flex items-center justify-center"
                                        :class="settings.adhan_sound === sound.id ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-600'"
                                    >
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-800 dark:text-white text-sm" x-text="sound.name"></span>
                                </div>
                                <div
                                    x-show="settings.adhan_sound === sound.id"
                                    class="w-6 h-6 bg-emerald-600 rounded-full flex items-center justify-center"
                                >
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Titreşim -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <span class="font-medium text-gray-800 dark:text-white text-sm">Titreşim</span>
                    </div>
                    <button
                        @click="settings.vibration = !settings.vibration"
                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors"
                        :class="settings.vibration ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-600'"
                    >
                        <span
                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-sm"
                            :class="settings.vibration ? 'translate-x-6' : 'translate-x-1'"
                        ></span>
                    </button>
                </div>

            </div>
        </section>

        <!-- Kaydet Butonu -->
        <div class="fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 p-4">
            <div class="max-w-lg mx-auto">
                <button
                    @click="saveSettings()"
                    :disabled="saving"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-400 text-white py-3 rounded-xl font-bold text-sm transition-colors flex items-center justify-center gap-2"
                >
                    <svg x-show="saving" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="saving ? 'Kaydediliyor...' : 'Ayarları Kaydet'"></span>
                </button>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function settingsApp() {
    return {
        saving: false,
        districts: [],
        languages: [
            { code: 'tr', name: 'Türkçe', flag: '🇹🇷' },
            { code: 'en', name: 'English', flag: '🇬🇧' },
            { code: 'ar', name: 'العربية', flag: '🇸🇦' }
        ],
        adhanSounds: [
            { id: 'marmara', name: 'Marmara İlahileri' },
            { id: 'surrevver', name: 'Surevver' },
            { id: 'mekke', name: 'Mekke Ezanı' },
            { id: 'medine', name: 'Medine Ezanı' },
            { id: 'standard', name: 'Standart' }
        ],
        settings: {
            theme: '<?php echo e($settings["theme"] ?? "light"); ?>',
            language: '<?php echo e($settings["language"] ?? "tr"); ?>',
            font_size: <?php echo e($settings["font_size"] ?? 16); ?>,
            city: '<?php echo e($settings["city"] ?? ""); ?>',
            district: '<?php echo e($settings["district"] ?? ""); ?>',
            calculation_method: '<?php echo e($settings["calculation_method"] ?? "diyanet"); ?>',
            adhan_sound: '<?php echo e($settings["adhan_sound"] ?? "marmara"); ?>',
            vibration: <?php echo e(($settings["vibration"] ?? true) ? 'true' : 'false'); ?>,
            notifications: {
                prayer: <?php echo e(($settings["notifications"]["prayer"] ?? true) ? 'true' : 'false'); ?>,
                hatim: <?php echo e(($settings["notifications"]["hatim"] ?? true) ? 'true' : 'false'); ?>,
                dua: <?php echo e(($settings["notifications"]["dua"] ?? true) ? 'true' : 'false'); ?>,
                hadith: <?php echo e(($settings["notifications"]["hadith"] ?? true) ? 'true' : 'false'); ?>
            }
        },
        init() {
            if (this.settings.theme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        },
        toggleTheme() {
            this.settings.theme = this.settings.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.classList.toggle('dark');
        },
        getFontSizeLabel() {
            const size = parseInt(this.settings.font_size);
            if (size <= 14) return 'Küçük';
            if (size <= 18) return 'Orta';
            if (size <= 22) return 'Büyük';
            return 'Çok Büyük';
        },
        loadDistricts() {
            if (!this.settings.city) {
                this.districts = [];
                return;
            }
            // API call to load districts
            fetch(`/api/districts/${this.settings.city}`)
                .then(res => res.json())
                .then(data => {
                    this.districts = data.districts || [];
                });
        },
        playSound(soundId) {
            // Play adhan sound preview
            const audio = new Audio(`/sounds/adhan/${soundId}.mp3`);
            audio.play().catch(() => {});
        },
        saveSettings() {
            this.saving = true;
            fetch('/api/profile/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(this.settings)
            })
            .then(res => res.json())
            .then(data => {
                this.saving = false;
                if (data.success) {
                    // Show success toast
                    alert('Ayarlar kaydedildi!');
                }
            })
            .catch(() => {
                this.saving = false;
            });
        }
    };
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
