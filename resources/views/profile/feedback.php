<?php $hideNav = true; ?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-24" x-data="{ sending: false, selectedCategory: '<?php echo e($old['category'] ?? 'oneri'); ?>' }">

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="/profil" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('feedback'); ?></h1>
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
            <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                <?php echo __('feedback_desc'); ?>
            </p>
        </div>

        <form method="POST" action="/profil/geri-bildirim" @submit="sending = true">

            <div class="space-y-5">

                <!-- Category -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3"><?php echo __('feedback_category'); ?></label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative flex flex-col items-center gap-2 p-4 bg-white dark:bg-gray-800 border-2 rounded-xl cursor-pointer transition-all"
                               :class="selectedCategory === 'yapi_kur' ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-900/20' : 'border-gray-200 dark:border-gray-700 hover:border-emerald-300'">
                            <input type="radio" name="category" value="yapi_kur" class="sr-only"
                                   @click="selectedCategory = 'yapi_kur'"
                                   <?php echo (!empty($old['category']) && $old['category'] === 'yapi_kur') ? 'checked' : ''; ?>>
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo __('category_yapi_kur'); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 text-center"><?php echo __('category_yapi_kur_desc'); ?></span>
                        </label>

                        <label class="relative flex flex-col items-center gap-2 p-4 bg-white dark:bg-gray-800 border-2 rounded-xl cursor-pointer transition-all"
                               :class="selectedCategory === 'istek' ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-900/20' : 'border-gray-200 dark:border-gray-700 hover:border-emerald-300'">
                            <input type="radio" name="category" value="istek" class="sr-only"
                                   @click="selectedCategory = 'istek'"
                                   <?php echo (!empty($old['category']) && $old['category'] === 'istek') ? 'checked' : ''; ?>>
                            <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo __('category_istek'); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 text-center"><?php echo __('category_istek_desc'); ?></span>
                        </label>

                        <label class="relative flex flex-col items-center gap-2 p-4 bg-white dark:bg-gray-800 border-2 rounded-xl cursor-pointer transition-all"
                               :class="selectedCategory === 'oneri' ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-900/20' : 'border-gray-200 dark:border-gray-700 hover:border-emerald-300'">
                            <input type="radio" name="category" value="oneri" class="sr-only"
                                   @click="selectedCategory = 'oneri'"
                                   <?php echo (!empty($old['category']) && $old['category'] === 'oneri') ? 'checked' : ''; ?>>
                            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo __('category_oneri'); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 text-center"><?php echo __('category_oneri_desc'); ?></span>
                        </label>

                        <label class="relative flex flex-col items-center gap-2 p-4 bg-white dark:bg-gray-800 border-2 rounded-xl cursor-pointer transition-all"
                               :class="selectedCategory === 'sikayet' ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-900/20' : 'border-gray-200 dark:border-gray-700 hover:border-emerald-300'">
                            <input type="radio" name="category" value="sikayet" class="sr-only"
                                   @click="selectedCategory = 'sikayet'"
                                   <?php echo (!empty($old['category']) && $old['category'] === 'sikayet') ? 'checked' : ''; ?>>
                            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo __('category_sikayet'); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 text-center"><?php echo __('category_sikayet_desc'); ?></span>
                        </label>
                    </div>
                </div>

                <!-- Subject -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('subject'); ?></label>
                    <input type="text" name="subject" required value="<?php echo e($old['subject'] ?? ''); ?>"
                           placeholder="<?php echo __('subject_placeholder'); ?>"
                           class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"/>
                </div>

                <!-- Message -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('message'); ?></label>
                    <textarea name="description" rows="6" required
                              class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-transparent resize-none"
                              placeholder="<?php echo __('message_placeholder'); ?>"><?php echo e($old['description'] ?? ''); ?></textarea>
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
                    <span x-text="sending ? '<?php echo __('loading'); ?>' : '<?php echo __('send_feedback'); ?>'"></span>
                </button>
            </div>

        </form>
        <?php endif; ?>

    </div>
</div>


