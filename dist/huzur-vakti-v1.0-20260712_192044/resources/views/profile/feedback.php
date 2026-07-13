<?php $hideNav = true; ?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-24" x-data="{ sending: false }">

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="/profil/hakkinda" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white">Geri Bildirim</h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">

        <?php if (!empty($success)): ?>
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-xl mb-6 text-sm">
                <?php echo e($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-xl mb-6 text-sm">
                <?php echo e($error); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($success)): ?>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 mb-6">
            <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed mb-4">
                Görüşleriniz bizim için değerli! Uygulamayı daha iyi hale getirmemize yardımcı olun.
            </p>
        </div>

        <form method="POST" action="/profil/geri-bildirim" @submit="sending = true">

            <div class="space-y-4">

                <!-- Subject -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Konu</label>
                    <input type="text" name="subject" required value="<?php echo e($old['subject'] ?? ''); ?>"
                           placeholder="Kısa bir konu başlığı"
                           class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"/>
                </div>

                <!-- Message -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Mesajınız</label>
                    <textarea name="description" rows="6" required
                              class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-transparent resize-none"
                              placeholder="Görüşlerinizi buraya yazın..."><?php echo e($old['description'] ?? ''); ?></textarea>
                </div>

            </div>

            <!-- Submit -->
            <div class="mt-6">
                <button type="submit" :disabled="sending"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-400 text-white py-3 rounded-xl font-bold text-sm transition-colors flex items-center justify-center gap-2">
                    <svg x-show="sending" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="sending ? 'Gönderiliyor...' : 'Gönder'"></span>
                </button>
            </div>

        </form>
        <?php endif; ?>

    </div>
</div>
