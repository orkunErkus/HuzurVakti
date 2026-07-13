<?php $hideNav = true; ?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-24" x-data="locationApp()">

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="/profil" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white">Konum Ayarları</h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">
        <form method="POST" action="/profil/konum">

            <!-- Auto Location -->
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
                            <span class="font-medium text-gray-800 dark:text-white text-sm block">Otomatik Konum</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">GPS ile konum tespiti</span>
                        </div>
                    </div>
                    <label class="relative inline-flex cursor-pointer">
                        <input type="checkbox" name="auto_location" value="1" class="sr-only peer"
                               <?php echo ($settings['auto_location'] ?? 0) ? 'checked' : ''; ?>
                               @change="autoLocation = $event.target.checked">
                        <div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>
            </div>

            <!-- City -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-4">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">İl</label>
                <select name="city"
                        x-model="city"
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500">
                    <option value="">İl seçin</option>
                    <option value="istanbul" <?php echo ($settings['city'] ?? '') === 'istanbul' ? 'selected' : ''; ?>>İstanbul</option>
                    <option value="ankara" <?php echo ($settings['city'] ?? '') === 'ankara' ? 'selected' : ''; ?>>Ankara</option>
                    <option value="izmir" <?php echo ($settings['city'] ?? '') === 'izmir' ? 'selected' : ''; ?>>İzmir</option>
                    <option value="bursa" <?php echo ($settings['city'] ?? '') === 'bursa' ? 'selected' : ''; ?>>Bursa</option>
                    <option value="antalya" <?php echo ($settings['city'] ?? '') === 'antalya' ? 'selected' : ''; ?>>Antalya</option>
                    <option value="konya" <?php echo ($settings['city'] ?? '') === 'konya' ? 'selected' : ''; ?>>Konya</option>
                    <option value="adana" <?php echo ($settings['city'] ?? '') === 'adana' ? 'selected' : ''; ?>>Adana</option>
                    <option value="gaziantep" <?php echo ($settings['city'] ?? '') === 'gaziantep' ? 'selected' : ''; ?>>Gaziantep</option>
                    <option value="kayseri" <?php echo ($settings['city'] ?? '') === 'kayseri' ? 'selected' : ''; ?>>Kayseri</option>
                    <option value="diyarbakir" <?php echo ($settings['city'] ?? '') === 'diyarbakir' ? 'selected' : ''; ?>>Diyarbakır</option>
                </select>
            </div>

            <!-- District -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-8">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">İlçe</label>
                <select name="district"
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500">
                    <option value="">İlçe seçin</option>
                    <option value="fatih" <?php echo ($settings['district'] ?? '') === 'fatih' ? 'selected' : ''; ?>>Fatih</option>
                    <option value="uskudar" <?php echo ($settings['district'] ?? '') === 'uskudar' ? 'selected' : ''; ?>>Üsküdar</option>
                    <option value="besiktas" <?php echo ($settings['district'] ?? '') === 'besiktas' ? 'selected' : ''; ?>>Beşiktaş</option>
                </select>
            </div>

            <!-- Save Button -->
            <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-bold text-sm transition-colors">
                Kaydet
            </button>

        </form>
    </div>
</div>

<script>
function locationApp() {
    return {
        city: <?php echo json_encode($settings['city'] ?? ''); ?>,
        autoLocation: <?php echo ($settings['auto_location'] ?? 0) ? 'true' : 'false'; ?>
    };
}
</script>
