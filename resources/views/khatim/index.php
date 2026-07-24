<?php
$activeHatims = array_filter($khatims ?? [], fn($k) => $k['status'] === 'active');
$completedHatims = array_filter($khatims ?? [], fn($k) => $k['status'] === 'completed');
$totalCompleted = count($completedHatims);
$readingStreak = 0;
?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-20" x-data="khatimApp()" x-init="init()">

    <!-- Toast Notification -->
    <div
        x-show="toast.show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="fixed top-4 left-1/2 -translate-x-1/2 z-[100] px-5 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2"
        :class="{
            'bg-emerald-500 text-white': toast.type === 'success',
            'bg-red-500 text-white': toast.type === 'error',
            'bg-yellow-500 text-white': toast.type === 'warning'
        }"
        style="display: none;"
    >
        <template x-if="toast.type === 'success'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </template>
        <template x-if="toast.type === 'error'">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </template>
        <span x-text="toast.message"></span>
    </div>

    <!-- Header -->
    <div class="bg-emerald-600 text-white px-4 pt-6 pb-8 rounded-b-3xl shadow-lg">
        <div class="max-w-lg mx-auto">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-2xl font-bold"><?php echo __('khatim_tracking'); ?></h1>
                <button
                    @click="showNewHatimModal = true"
                    class="bg-white text-emerald-600 px-4 py-2 rounded-xl font-semibold text-sm hover:bg-emerald-50 transition-colors flex items-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <?php echo __('new_khatim'); ?>
                </button>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-3 text-center">
                    <div class="text-2xl font-bold"><?php echo e($totalCompleted ?? 0); ?></div>
                    <div class="text-emerald-100 text-xs mt-1"><?php echo __('completed_khatim'); ?></div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-3 text-center">
                    <div class="text-2xl font-bold"><?php echo e($readingStreak ?? 0); ?></div>
                    <div class="text-emerald-100 text-xs mt-1"><?php echo __('daily_streak_days'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 mt-4">

        <!-- Active Hatims -->
        <section class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('active_hatims'); ?></h2>
                <span class="bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs font-semibold px-3 py-1 rounded-full">
                    <?php echo e(count($activeHatims)); ?> <?php echo __('active'); ?>
                </span>
            </div>

            <?php if(!empty($activeHatims)): ?>
                <div class="space-y-4">
                    <?php foreach($activeHatims as $hatim): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <div class="p-4">
                                <!-- Hatim Header -->
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-800 dark:text-white text-base">
                                            <?php echo e($hatim['title'] ?? 'Hatim'); ?>
                                        </h3>
                                        <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">
                                            <?php echo __('start_date'); ?>: <?php echo e($hatim['start_date'] ?? ''); ?>
                                        </p>
                                    </div>
                                    <div class="bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 px-3 py-1 rounded-full text-xs font-bold">
                                        <?php echo e(($hatim['completed_juz'] ?? 0) . '/' . ($hatim['target_juz'] ?? 30)); ?> <?php echo __('juz'); ?>
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div class="mb-3">
                                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                                        <span><?php echo __('progress'); ?></span>
                                        <span><?php echo e($hatim['progress_percentage'] ?? 0); ?>%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                        <div
                                            class="bg-gradient-to-r from-emerald-500 to-emerald-600 h-3 rounded-full transition-all duration-500"
                                            style="width: <?php echo e($hatim['progress_percentage'] ?? 0); ?>%"
                                        ></div>
                                    </div>
                                </div>

                                <!-- Circular Progress -->
                                <div class="flex items-center justify-center mb-3">
                                    <div class="relative w-24 h-24">
                                        <svg class="w-24 h-24 transform -rotate-90" viewBox="0 0 100 100">
                                            <circle cx="50" cy="50" r="42" stroke-width="8" fill="none"
                                                class="stroke-gray-200 dark:stroke-gray-700"/>
                                            <circle cx="50" cy="50" r="42" stroke-width="8" fill="none"
                                                class="stroke-emerald-500"
                                                stroke-linecap="round"
                                                stroke-dasharray="264"
                                                stroke-dashoffset="<?php echo e(264 - (264 * ($hatim['progress_percentage'] ?? 0) / 100)); ?>"
                                            />
                                        </svg>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                                            <span class="text-xl font-bold text-gray-800 dark:text-white">
                                                <?php echo e($hatim['progress_percentage'] ?? 0); ?>%
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mark Cüz as Read -->
                                <div class="flex items-center gap-2">
                                    <select
                                        x-model="selectedCuz"
                                        class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-xl px-3 py-2 border-0 focus:ring-2 focus:ring-emerald-500"
                                    >
                                        <option value=""><?php echo __('select_juz'); ?>...</option>
                                        <?php for($i = 1; $i <= 30; $i++): ?>
                                            <option value="<?php echo e($i); ?>"><?php echo __('juz'); ?> <?php echo e($i); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                    <button
                                        @click="markCuzRead(<?php echo e($hatim['id'] ?? 0); ?>)"
                                        :disabled="!selectedCuz"
                                        class="bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-300 disabled:dark:bg-gray-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-colors"
                                    >
                                        <?php echo __('mark_as_read'); ?>
                                    </button>
                                </div>
                            </div>

                            <!-- Quick Cüz Grid -->
                            <div class="border-t border-gray-100 dark:border-gray-700 p-3">
                                <div class="grid grid-cols-10 gap-1">
                                    <?php
                                    $readCuzs = [];
                                    if (isset($hatim['completed_juzes']) && is_array($hatim['completed_juzes'])) {
                                        foreach ($hatim['completed_juzes'] as $cj) {
                                            $readCuzs[] = is_array($cj) ? ($cj['juz_number'] ?? 0) : 0;
                                        }
                                    }
                                    ?>
                                    <?php for($i = 1; $i <= 30; $i++): ?>
                                        <button
                                            @click="quickMarkCuz(<?php echo e($hatim['id'] ?? 0); ?>, <?php echo e($i); ?>)"
                                            class="w-full aspect-square rounded text-xs font-semibold transition-all
                                                <?php echo e(in_array($i, $readCuzs) ? 'bg-emerald-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/30'); ?>"
                                        >
                                            <?php echo e($i); ?>
                                        </button>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-sm">
                    <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-2"><?php echo __('no_active_khatim'); ?></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-4"><?php echo __('start_new_khatim_message'); ?></p>
                    <button
                        @click="showNewHatimModal = true"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-xl text-sm font-semibold transition-colors"
                    >
                        <?php echo __('create_new_khatim'); ?>
                    </button>
                </div>
            <?php endif; ?>
        </section>

        <!-- Completed Hatims -->
        <section class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('completed_hatims'); ?></h2>
                <span class="bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 text-xs font-semibold px-3 py-1 rounded-full">
                    <?php echo e(count($completedHatims)); ?> <?php echo __('completed'); ?>
                </span>
            </div>

            <?php if(!empty($completedHatims)): ?>
                <div class="space-y-3">
                    <?php foreach($completedHatims as $hatim): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 dark:text-white text-sm truncate">
                                        <?php echo e($hatim['title'] ?? 'Tamamlanan Hatim'); ?>
                                    </h3>
                                    <p class="text-gray-500 dark:text-gray-400 text-xs">
                                        <?php echo __('completion_date'); ?>: <?php echo e($hatim['completed_date'] ?? ''); ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <div class="text-emerald-600 dark:text-emerald-400 font-bold text-sm">30/30</div>
                                    <div class="text-gray-400 text-xs">%100</div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 text-center shadow-sm">
                    <p class="text-gray-500 dark:text-gray-400 text-sm"><?php echo __('no_completed_khatim_yet'); ?></p>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- New Hatim Modal -->
    <div
        x-show="showNewHatimModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-black/50" @click="showNewHatimModal = false"></div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 relative z-10 shadow-2xl">
            <div class="w-12 h-1 bg-gray-300 dark:bg-gray-600 rounded-full mx-auto mb-4"></div>
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4"><?php echo __('create_new_khatim'); ?></h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"><?php echo __('khatim_name'); ?></label>
                    <input
                        x-model="newHatim.title"
                        type="text"
                        placeholder="<?php echo __('example_family_khatim'); ?>"
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"
                    />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"><?php echo __('category'); ?></label>
                    <select
                        x-model="newHatim.category"
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"
                    >
                        <option value="personal"><?php echo __('personal'); ?></option>
                        <option value="family"><?php echo __('family'); ?></option>
                        <option value="deceased"><?php echo __('deceased'); ?></option>
                        <option value="special"><?php echo __('special_intention'); ?></option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"><?php echo __('intention'); ?></label>
                    <textarea
                        x-model="newHatim.niyet"
                        rows="3"
                        placeholder="<?php echo __('write_your_intention'); ?>..."
                        class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500 resize-none"
                    ></textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button
                    @click="showNewHatimModal = false"
                    class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-semibold text-sm hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                >
                    <?php echo __('cancel'); ?>
                </button>
                <button
                    @click="createHatim()"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-semibold text-sm transition-colors"
                >
                    <?php echo __('create'); ?>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function khatimApp() {
    return {
        showNewHatimModal: false,
        selectedCuz: '',
        toast: { show: false, message: '', type: 'success' },
        newHatim: {
            title: '',
            category: 'personal',
            niyet: ''
        },
        init() {
        },
        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3000);
        },
        async markCuzRead(hatimId) {
            if (!this.selectedCuz) return;
            try {
                const res = await fetch('/api/v1/khatim/progress', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        khatim_id: hatimId,
                        juz_number: parseInt(this.selectedCuz)
                    })
                });
                const data = await res.json();
                if (data.success) {
                    this.showToast('<?php echo __('juz_marked'); ?>');
                    setTimeout(() => location.reload(), 800);
                } else {
                    this.showToast(data.message || '<?php echo __('operation_failed'); ?>', 'error');
                }
            } catch (e) {
                this.showToast('<?php echo __('connection_error'); ?>', 'error');
            }
            this.selectedCuz = '';
        },
        async quickMarkCuz(hatimId, cuz) {
            try {
                const res = await fetch('/api/v1/khatim/progress', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        khatim_id: hatimId,
                        juz_number: cuz
                    })
                });
                const data = await res.json();
                if (data.success) {
                    this.showToast('<?php echo __('juz_marked'); ?>');
                    setTimeout(() => location.reload(), 800);
                } else {
                    this.showToast(data.message || '<?php echo __('operation_failed'); ?>', 'error');
                }
            } catch (e) {
                this.showToast('<?php echo __('connection_error'); ?>', 'error');
            }
        },
        async createHatim() {
            if (!this.newHatim.title) return;
            try {
                const res = await fetch('/api/v1/khatim/create', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        title: this.newHatim.title,
                        description: this.newHatim.niyet || '',
                        category: this.newHatim.category
                    })
                });
                const data = await res.json();
                if (data.success) {
                    this.showToast('<?php echo __('khatim_created'); ?>');
                    this.showNewHatimModal = false;
                    this.newHatim = { title: '', category: 'personal', niyet: '' };
                    setTimeout(() => location.reload(), 800);
                } else {
                    this.showToast(data.message || '<?php echo __('could_not_create'); ?>', 'error');
                }
            } catch (e) {
                this.showToast('<?php echo __('connection_error'); ?>', 'error');
            }
        }
    };
}
</script>
