<?php
/**
 * Admin Dashboard
 * @var array $stats
 * @var array $recentActivity
 * @var array $userGrowth
 * @var array $dailyActiveUsers
 */
?>

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 dark:bg-gray-900" x-data="adminDashboard()">

    <!-- Top Navigation -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('home')); ?>" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg font-bold text-gray-800 dark:text-white">Admin Panel</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Hosgeldiniz, <?php echo e($user['name'] ?? 'Admin'); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center relative">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-[10px] text-white flex items-center justify-center font-bold">3</span>
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-6">

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo e(number_format($stats['total_users'] ?? 0)); ?></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Toplam Kullanici</div>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1">
                    <span class="text-emerald-600 dark:text-emerald-400 text-xs font-semibold">+<?php echo e($stats['user_growth'] ?? 0); ?>%</span>
                    <span class="text-gray-400 text-xs">bu ay</span>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($stats['today_logins'] ?? 0); ?></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Bugun Giris</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($stats['active_users'] ?? 0); ?></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Aktif Kullanici</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($stats['today_notifications'] ?? 0); ?></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Bugun Bildirim</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo e(number_format($stats['read_verses'] ?? 0)); ?></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Okunan Ayet</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($stats['khatim_count'] ?? 0); ?></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Hatim Sayisi</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-800 dark:text-white text-sm">Son 30 Gun Kullanici Artisi</h3>
                </div>
                <div class="h-64 flex items-end gap-1">
                    <?php $maxVal = max(array_column($userGrowth ?? [['count' => 0]], 'count')) ?: 1; ?>
                    <?php foreach($userGrowth ?? [] as $i => $d): ?>
                        <div class="flex-1 flex flex-col items-center gap-1" title="<?php echo e($d['date'] ?? ''); ?>">
                            <div class="w-full bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t" style="height: <?php echo e(($d['count'] / $maxVal) * 200); ?>px"></div>
                            <?php if($i % 5 === 0): ?>
                                <span class="text-[10px] text-gray-400"><?php echo e(substr($d['date'] ?? '', 5, 5)); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-800 dark:text-white text-sm">Gunluk Aktif Kullanicilar</h3>
                </div>
                <div class="h-64 flex items-end gap-1">
                    <?php $maxAct = max(array_column($dailyActiveUsers ?? [['count' => 0]], 'count')) ?: 1; ?>
                    <?php foreach($dailyActiveUsers ?? [] as $i => $d): ?>
                        <div class="flex-1 flex flex-col items-center gap-1" title="<?php echo e($d['date'] ?? ''); ?>">
                            <div class="w-full bg-gradient-to-t from-blue-600 to-blue-400 rounded-t" style="height: <?php echo e(($d['count'] / $maxAct) * 200); ?>px"></div>
                            <span class="text-[10px] text-gray-400"><?php echo e(substr($d['date'] ?? '', -2)); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <h3 class="font-bold text-gray-800 dark:text-white text-sm mb-4">Son Aktiviteler</h3>
                <div class="space-y-3">
                    <?php foreach($recentActivity ?? [] as $act): ?>
                        <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 <?php echo e($act['icon_bg'] ?? 'bg-gray-100 dark:bg-gray-700'); ?>">
                                <?php echo $act['icon'] ?? ''; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-gray-800 dark:text-white text-sm truncate"><?php echo e($act['description'] ?? ''); ?></p>
                                <p class="text-gray-400 text-xs"><?php echo e($act['time'] ?? ''); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <h3 class="font-bold text-gray-800 dark:text-white text-sm mb-4">Hizli Islemler</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="<?php echo e(route('admin.users')); ?>" class="flex flex-col items-center gap-2 p-4 bg-gray-50 dark:bg-gray-750 rounded-xl hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors">
                        <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Kullanicilar</span>
                    </a>
                    <a href="<?php echo e(route('admin.content')); ?>" class="flex flex-col items-center gap-2 p-4 bg-gray-50 dark:bg-gray-750 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Icerik</span>
                    </a>
                    <a href="<?php echo e(route('admin.notifications')); ?>" class="flex flex-col items-center gap-2 p-4 bg-gray-50 dark:bg-gray-750 rounded-xl hover:bg-amber-50 dark:hover:bg-amber-900/20 transition-colors">
                        <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Bildirimler</span>
                    </a>
                    <a href="<?php echo e(route('admin.settings')); ?>" class="flex flex-col items-center gap-2 p-4 bg-gray-50 dark:bg-gray-750 rounded-xl hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-colors">
                        <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Ayarlar</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function adminDashboard() {
    return {
        init() {}
    };
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
