<?php
/**
 * Profil Sayfası
 * @var array $user
 * @var array $settings
 */
?>

<?php $__env->startSection('title', 'Profil'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-20" x-data="profileApp()">

    <!-- Header -->
    <div class="bg-emerald-600 text-white px-4 pt-6 pb-16 rounded-b-3xl shadow-lg">
        <div class="max-w-lg mx-auto text-center">
            <div class="relative inline-block mb-4">
                <?php if(!empty($user['avatar'])): ?>
                    <img
                        src="<?php echo e($user['avatar']); ?>"
                        alt="<?php echo e($user['name']); ?>"
                        class="w-20 h-20 rounded-full object-cover border-4 border-white/20"
                    />
                <?php else: ?>
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center border-4 border-white/20">
                        <span class="text-3xl font-bold">
                            <?php echo e(mb_substr($user['name'] ?? 'K', 0, 1)); ?>
                        </span>
                    </div>
                <?php endif; ?>
                <button class="absolute bottom-0 right-0 w-7 h-7 bg-white rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
            <h1 class="text-xl font-bold"><?php echo e($user['name'] ?? 'Kullanıcı'); ?></h1>
            <p class="text-emerald-100 text-sm mt-1"><?php echo e($user['email'] ?? ''); ?></p>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 -mt-8">

        <!-- Settings Cards -->
        <div class="space-y-3">

            <!-- Profil Bilgileri -->
            <a href="<?php echo e(route('profile.edit')); ?>"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Profil Bilgileri</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Ad, e-posta, telefon</p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Bildirimler -->
            <a href="<?php echo e(route('profile.notifications')); ?>"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Bildirimler</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Bildirim tercihleri</p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Tema -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4">
                <div class="w-11 h-11 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Tema</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">
                        <?php echo e($settings['theme'] == 'dark' ? 'Karanlık' : 'Açık'); ?>
                    </p>
                </div>
                <button
                    @click="toggleTheme()"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors"
                    :class="isDark ? 'bg-emerald-600' : 'bg-gray-300'"
                >
                    <span
                        class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                        :class="isDark ? 'translate-x-6' : 'translate-x-1'"
                    ></span>
                </button>
            </div>

            <!-- Dil -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4">
                <div class="w-11 h-11 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Dil</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">
                        <?php echo e($settings['language'] ?? 'Türkçe'); ?>
                    </p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>

            <!-- Yazı Boyutu -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4">
                <div class="w-11 h-11 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Yazı Boyutu</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">
                        <?php echo e($settings['font_size'] ?? 'Orta'); ?>
                    </p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>

            <!-- Konum Ayarları -->
            <a href="<?php echo e(route('profile.location')); ?>"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Konum Ayarları</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Şehir ve ilçe seçimi</p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Hesap Güvenliği -->
            <a href="<?php echo e(route('profile.security')); ?>"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-yellow-100 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Hesap Güvenliği</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Şifre ve güvenlik ayarları</p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Gizlilik -->
            <a href="<?php echo e(route('profile.privacy')); ?>"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Gizlilik</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Gizlilik tercihleri</p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Hakkında -->
            <a href="<?php echo e(route('profile.about')); ?>"
               class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                <div class="w-11 h-11 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Hakkında</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Uygulama hakkında</p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <!-- Çıkış Yap -->
            <button
                @click="showLogoutModal = true"
                class="w-full bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-red-100 dark:border-red-900/30 p-4 flex items-center gap-4 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors"
            >
                <div class="w-11 h-11 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0 text-left">
                    <h3 class="font-semibold text-red-600 dark:text-red-400 text-sm">Çıkış Yap</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Hesabınızdan çıkış yapın</p>
                </div>
            </button>

        </div>

        <!-- App Version -->
        <div class="text-center mt-8 mb-4">
            <p class="text-gray-400 dark:text-gray-500 text-xs">Huzur Vakti v1.0.0</p>
        </div>
    </div>

    <!-- Logout Modal -->
    <div
        x-show="showLogoutModal"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-black/50" @click="showLogoutModal = false"></div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-sm p-6 relative z-10">
            <div class="text-center">
                <div class="w-14 h-14 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">Çıkış Yap</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-6">Hesabınızdan çıkış yapmak istediğinize emin misiniz?</p>
                <div class="flex gap-3">
                    <button
                        @click="showLogoutModal = false"
                        class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-semibold text-sm hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                    >
                        İptal
                    </button>
                    <a
                        href="<?php echo e(route('logout')); ?>"
                        method="POST"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-semibold text-sm transition-colors text-center"
                    >
                        Çıkış Yap
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function profileApp() {
    return {
        isDark: document.documentElement.classList.contains('dark'),
        showLogoutModal: false,
        toggleTheme() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark');
            // Save to API
        }
    };
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
