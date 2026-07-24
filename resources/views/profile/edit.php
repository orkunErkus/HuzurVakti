<?php $hideNav = true; ?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-24" x-data="{ saving: false, previewAvatar(event) { const file = event.target.files[0]; if (!file) return; const reader = new FileReader(); reader.onload = (e) => { const preview = document.getElementById('avatarPreview'); if (preview.tagName === 'IMG') { preview.src = e.target.result; } else { const img = document.createElement('img'); img.id = 'avatarPreview'; img.src = e.target.result; img.className = 'w-24 h-24 rounded-full object-cover border-4 border-emerald-200 dark:border-emerald-800'; preview.parentNode.replaceChild(img, preview); } }; reader.readAsDataURL(file); } }">

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="/profil" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('profile_info'); ?></h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">
        <form method="POST" action="/profil/duzenle" enctype="multipart/form-data" @submit="saving = true">

            <!-- Avatar -->
            <div class="text-center mb-8">
                <div class="relative inline-block">
                    <input type="file" name="avatar" id="avatarInput" accept="image/*" class="hidden"
                           x-ref="avatarInput" @change="previewAvatar($event)">
                    <?php if(!empty($user['avatar'])): ?>
                        <img src="<?php echo e($user['avatar']); ?>" alt="Avatar" id="avatarPreview"
                             class="w-24 h-24 rounded-full object-cover border-4 border-emerald-200 dark:border-emerald-800"/>
                    <?php else: ?>
                        <div id="avatarPreview" class="w-24 h-24 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center border-4 border-emerald-200 dark:border-emerald-800">
                            <span class="text-4xl font-bold text-emerald-600 dark:text-emerald-400">
                                <?php echo e(mb_substr($user['full_name'] ?? 'K', 0, 1)); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <button type="button" @click="$refs.avatarInput.click()" class="absolute bottom-0 right-0 w-8 h-8 bg-emerald-600 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Form Fields -->
            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('full_name'); ?></label>
                    <input type="text" name="full_name" value="<?php echo e($user['full_name'] ?? ''); ?>"
                           class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"/>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('email'); ?></label>
                    <input type="email" name="email" value="<?php echo e($user['email'] ?? ''); ?>"
                           class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"/>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?php echo __('phone'); ?></label>
                    <input type="tel" name="phone" value="<?php echo e($user['phone'] ?? ''); ?>"
                           placeholder="05XX XXX XX XX"
                           class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"/>
                </div>

            </div>

            <!-- Save Button -->
            <div class="mt-8">
                <button type="submit" :disabled="saving"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-400 text-white py-3 rounded-xl font-bold text-sm transition-colors flex items-center justify-center gap-2">
                    <svg x-show="saving" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="saving ? '<?php echo __('loading'); ?>' : '<?php echo __('save'); ?>'"></span>
                </button>
            </div>

        </form>
    </div>
</div>
