<?php
/**
 * Icerik Yonetimi Sayfasi
 * @var array $prayers
 * @var array $hadiths
 * @var array $religiousDays
 * @var string $activeTab
 * @var array $categories
 */
?>

<?php $__env->startSection('title', 'Icerik Yonetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 dark:bg-gray-900" x-data="contentApp()" x-init="init()">

    <!-- Top Bar -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="text-lg font-bold text-gray-800 dark:text-white">Icerik Yonetimi</h1>
            </div>
            <button @click="showAddModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-semibold flex items-center gap-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Yeni Ekle
            </button>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-6">

        <!-- Tabs -->
        <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
            <button
                @click="activeTab = 'prayers'"
                class="flex-shrink-0 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all"
                :class="activeTab === 'prayers' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-700'"
            >
                Dualar
            </button>
            <button
                @click="activeTab = 'hadiths'"
                class="flex-shrink-0 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all"
                :class="activeTab === 'hadiths' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-700'"
            >
                Hadisler
            </button>
            <button
                @click="activeTab = 'days'"
                class="flex-shrink-0 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all"
                :class="activeTab === 'days' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-700'"
            >
                Dini Gunler
            </button>
        </div>

        <!-- Category Filter -->
        <div class="mb-4">
            <select
                x-model="categoryFilter"
                @change="loadContent()"
                class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500"
            >
                <option value="">Tum Kategoriler</option>
                <?php foreach($categories ?? [] as $cat): ?>
                    <option value="<?php echo e($cat['id']); ?>"><?php echo e($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Prayers Tab -->
        <div x-show="activeTab === 'prayers'" class="space-y-3">
            <?php foreach($prayers ?? [] as $prayer): ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded text-xs font-bold">Dua</span>
                                <span class="text-gray-400 text-xs"><?php echo e($prayer['category'] ?? ''); ?></span>
                            </div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-sm mb-1"><?php echo e($prayer['title'] ?? ''); ?></h3>
                            <p class="text-gray-500 dark:text-gray-400 text-xs line-clamp-2"><?php echo e($prayer['content'] ?? ''); ?></p>
                        </div>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <button @click="editItem('prayer', <?php echo e(json_encode($prayer)); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button @click="deleteItem('prayer', <?php echo e($prayer['id']); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Hadiths Tab -->
        <div x-show="activeTab === 'hadiths'" class="space-y-3">
            <?php foreach($hadiths ?? [] as $hadith): ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded text-xs font-bold">Hadis</span>
                                <span class="text-gray-400 text-xs"><?php echo e($hadith['source'] ?? ''); ?></span>
                            </div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-sm mb-1"><?php echo e($hadith['title'] ?? ''); ?></h3>
                            <p class="text-gray-500 dark:text-gray-400 text-xs line-clamp-2"><?php echo e($hadith['content'] ?? ''); ?></p>
                            <p class="text-gray-400 text-xs mt-1">Ravi: <?php echo e($hadith['narrator'] ?? ''); ?></p>
                        </div>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <button @click="editItem('hadith', <?php echo e(json_encode($hadith)); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button @click="deleteItem('hadith', <?php echo e($hadith['id']); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Religious Days Tab -->
        <div x-show="activeTab === 'days'" class="space-y-3">
            <?php foreach($religiousDays ?? [] as $day): ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded text-xs font-bold">Gun</span>
                                <span class="text-gray-400 text-xs"><?php echo e($day['date'] ?? ''); ?></span>
                            </div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-sm mb-1"><?php echo e($day['name'] ?? ''); ?></h3>
                            <p class="text-gray-500 dark:text-gray-400 text-xs line-clamp-2"><?php echo e($day['description'] ?? ''); ?></p>
                        </div>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <button @click="editItem('day', <?php echo e(json_encode($day)); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button @click="deleteItem('day', <?php echo e($day['id']); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- Add/Edit Modal -->
    <div x-show="showAddModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="fixed inset-0 bg-black/50" @click="showAddModal = false"></div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-lg p-6 relative z-10 max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4" x-text="editMode ? 'Icerik Duzenle' : 'Yeni Icerik Ekle'"></h3>

            <div class="space-y-4">
                <!-- Content Type -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Icerik Turu</label>
                    <select x-model="form.type" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500">
                        <option value="prayer">Dua</option>
                        <option value="hadith">Hadis</option>
                        <option value="day">Dini Gun</option>
                    </select>
                </div>

                <!-- Title -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Baslik</label>
                    <input x-model="form.title" type="text" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"/>
                </div>

                <!-- Content -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Icerik</label>
                    <textarea x-model="form.content" rows="5" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500 resize-none"></textarea>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select x-model="form.category_id" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500">
                        <option value="">Kategori secin</option>
                        <?php foreach($categories ?? [] as $cat): ?>
                            <option value="<?php echo e($cat['id']); ?>"><?php echo e($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Narrator (for hadiths) -->
                <div x-show="form.type === 'hadith'">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Ravi</label>
                    <input x-model="form.narrator" type="text" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"/>
                </div>

                <!-- Source (for hadiths) -->
                <div x-show="form.type === 'hadith'">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Kaynak</label>
                    <input x-model="form.source" type="text" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"/>
                </div>

                <!-- Date (for days) -->
                <div x-show="form.type === 'day'">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Tarih</label>
                    <input x-model="form.date" type="date" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"/>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button @click="showAddModal = false; resetForm()" class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-semibold text-sm">Iptal</button>
                <button @click="saveContent()" :disabled="saving" class="flex-1 bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-400 text-white py-3 rounded-xl font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                    <svg x-show="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    <span x-text="saving ? 'Kaydediliyor...' : (editMode ? 'Guncelle' : 'Kaydet')"></span>
                </button>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function contentApp() {
    return {
        activeTab: '<?php echo e($activeTab ?? "prayers"); ?>',
        categoryFilter: '',
        showAddModal: false,
        editMode: false,
        saving: false,
        form: {
            id: null,
            type: 'prayer',
            title: '',
            content: '',
            category_id: '',
            narrator: '',
            source: '',
            date: ''
        },
        init() {},
        editItem(type, item) {
            this.form = {
                id: item.id,
                type: type === 'prayer' ? 'prayer' : type === 'hadith' ? 'hadith' : 'day',
                title: item.title || '',
                content: item.content || '',
                category_id: item.category_id || '',
                narrator: item.narrator || '',
                source: item.source || '',
                date: item.date || ''
            };
            this.editMode = true;
            this.showAddModal = true;
        },
        resetForm() {
            this.form = { id: null, type: 'prayer', title: '', content: '', category_id: '', narrator: '', source: '', date: '' };
            this.editMode = false;
        },
        saveContent() {
            this.saving = true;
            const url = this.editMode ? `/api/admin/content/${this.form.id}` : '/api/admin/content';
            const method = this.editMode ? 'PUT' : 'POST';
            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify(this.form)
            }).then(r => r.json()).then(() => {
                this.saving = false;
                this.showAddModal = false;
                location.reload();
            }).catch(() => { this.saving = false; });
        },
        deleteItem(type, id) {
            if (!confirm('Bu icerigi silmek istediginize emin misiniz?')) return;
            fetch(`/api/admin/content/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            }).then(() => location.reload());
        },
        loadContent() {
            window.location.href = `/admin/content?tab=${this.activeTab}&category=${this.categoryFilter}`;
        }
    };
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
