<?php $bottomNavActive = 'search'; ?>
<div class="min-h-screen bg-gray-50" x-data="searchApp()" x-init="init()">
    <!-- Search Header -->
    <div class="bg-white border-b border-gray-200 px-4 py-3 sticky top-0 z-30">
        <div class="max-w-lg mx-auto">
            <div class="relative">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" x-model="searchQuery" @input.debounce.300ms="performSearch()"
                    placeholder="<?php echo __('search.placeholder'); ?>"
                    class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded-xl pl-10 pr-10 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500 placeholder-gray-400 dark:placeholder-gray-500" autofocus>
                <button x-show="searchQuery.length > 0" @click="searchQuery = ''; results = []"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-4">
        <!-- Filter Tabs -->
        <div class="flex gap-2 mb-4 overflow-x-auto pb-2 -mx-4 px-4">
            <template x-for="tab in tabs" :key="tab.key">
                <button @click="activeTab = tab.key; performSearch()"
                    class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-semibold transition-all"
                    :class="activeTab === tab.key ? 'bg-emerald-600 text-white shadow-md' : 'bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-600'">
                    <span x-text="tab.label"></span>
                    <span x-show="tab.count > 0" class="ml-1 text-xs" x-text="`(${tab.count})`"></span>
                </button>
            </template>
        </div>

        <!-- Results Summary -->
        <div x-show="results.length > 0" class="mb-4">
            <p class="text-sm text-gray-500">
                <span x-text="totalResults"></span> <?php echo __('search.results_found'); ?>
                <span x-show="searchQuery" class="font-semibold text-emerald-600" x-text="`'${searchQuery}'`"></span>
            </p>
        </div>

        <!-- Loading -->
        <div x-show="loading" class="space-y-4">
            <template x-for="i in 3" :key="i">
                <div class="bg-white rounded-2xl p-4 animate-pulse">
                    <div class="h-5 bg-gray-200 rounded w-3/4 mb-2"></div>
                    <div class="h-4 bg-gray-200 rounded w-full mb-1"></div>
                    <div class="h-4 bg-gray-200 rounded w-2/3"></div>
                </div>
            </template>
        </div>

        <!-- Results -->
        <div x-show="!loading && results.length > 0" class="space-y-4">
            <template x-for="(group, groupName) in groupedResults" :key="groupName">
                <div>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2" x-text="getTypeLabel(groupName)"></h3>
                    <div class="space-y-3">
                        <template x-for="result in group" :key="result.id">
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow cursor-pointer"
                                @click="openResult(result)">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0 px-2 py-1 rounded-lg text-xs font-bold"
                                        :class="getTypeBadgeClass(result.type)" x-text="getTypeLabel(result.type)"></div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-gray-800 text-sm mb-1 line-clamp-1" x-text="result.title"></h4>
                                        <p class="text-gray-500 text-xs line-clamp-2" x-html="highlightMatch(result.content, searchQuery)"></p>
                                        <div class="flex items-center gap-2 mt-2" x-show="result.source">
                                            <span class="text-gray-400 text-xs" x-text="result.source"></span>
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-gray-300 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <!-- No Results -->
        <div x-show="!loading && searchQuery && results.length === 0" class="text-center py-16">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h3 class="font-bold text-gray-800 mb-2"><?php echo __('search.no_results'); ?></h3>
            <p class="text-gray-500 text-sm"><span x-text="searchQuery"></span> <?php echo __('search.no_results_found'); ?></p>
        </div>

        <!-- Initial State -->
        <div x-show="!loading && !searchQuery" class="text-center py-16">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h3 class="font-bold text-gray-800 mb-2"><?php echo __('search.title'); ?></h3>
            <p class="text-gray-500 text-sm"><?php echo __('search.placeholder_initial'); ?></p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <button @click="searchQuery = '<?php echo __('search.suggestion_quran'); ?>'; performSearch()" class="px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-full text-xs text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 transition-colors"><?php echo __('search.suggestion_quran'); ?></button>
                <button @click="searchQuery = '<?php echo __('search.suggestion_allah'); ?>'; performSearch()" class="px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-full text-xs text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 transition-colors"><?php echo __('search.suggestion_allah'); ?></button>
                <button @click="searchQuery = '<?php echo __('search.suggestion_patience'); ?>'; performSearch()" class="px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-full text-xs text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 transition-colors"><?php echo __('search.suggestion_patience'); ?></button>
            </div>
        </div>
    </div>
</div>

<script>
function searchApp() {
    return {
        searchQuery: '<?php echo e($query ?? ""); ?>',
        activeTab: '<?php echo e($activeTab ?? "all"); ?>',
        loading: false,
        results: [],
        totalResults: <?php echo e($totalResults ?? 0); ?>,
        tabs: [
            { key: 'all', label: <?php echo json_encode(__('search.tab_all')); ?>, count: 0 },
            { key: 'quran', label: <?php echo json_encode(__('search.tab_quran')); ?>, count: 0 },
            { key: 'hadith', label: <?php echo json_encode(__('search.tab_hadith')); ?>, count: 0 },
            { key: 'dua', label: <?php echo json_encode(__('search.tab_dua')); ?>, count: 0 },
            { key: 'esma', label: <?php echo json_encode(__('search.tab_esma')); ?>, count: 0 }
        ],
        init() {
            if (this.searchQuery) {
                this.performSearch();
            }
        },
        get groupedResults() {
            const groups = {};
            this.results.forEach(result => {
                const type = result.type || 'other';
                if (!groups[type]) groups[type] = [];
                groups[type].push(result);
            });
            return groups;
        },
        performSearch() {
            if (!this.searchQuery || this.searchQuery.length < 2) {
                this.results = [];
                return;
            }
            this.loading = true;
            fetch(`/api/v1/search?q=${encodeURIComponent(this.searchQuery)}&type=${this.activeTab}`)
                .then(res => res.json())
                .then(data => {
                    this.results = data.data?.results || [];
                    this.totalResults = data.data?.total || 0;
                    const counts = data.data?.counts || {};
                    this.tabs.forEach(tab => {
                        tab.count = tab.key === 'all' ? this.totalResults : (counts[tab.key] || 0);
                    });
                    this.loading = false;
                })
                .catch(() => {
                    this.loading = false;
                });
        },
        getTypeBadgeClass(type) {
            const classes = {
                quran: 'bg-emerald-100 text-emerald-700',
                hadith: 'bg-blue-100 text-blue-700',
                dua: 'bg-amber-100 text-amber-700',
                esma: 'bg-purple-100 text-purple-700'
            };
            return classes[type] || 'bg-gray-100 text-gray-700';
        },
        getTypeLabel(type) {
            const labels = {
                quran: <?php echo json_encode(__('search.type_quran')); ?>,
                hadith: <?php echo json_encode(__('search.type_hadith')); ?>,
                dua: <?php echo json_encode(__('search.type_dua')); ?>,
                esma: <?php echo json_encode(__('search.type_esma')); ?>,
                all: <?php echo json_encode(__('search.type_all')); ?>
            };
            return labels[type] || type;
        },
        highlightMatch(text, query) {
            if (!query || !text) return text || '';
            const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
            return text.replace(regex, '<mark class="bg-yellow-200 rounded px-0.5">$1</mark>');
        },
        openResult(result) {
            if (result.type === 'quran') {
                window.location.href = `/kuran`;
            } else if (result.type === 'hadith') {
                window.location.href = `/hadis/${result.id}`;
            } else if (result.type === 'dua') {
                window.location.href = `/dualar`;
            } else if (result.type === 'esma') {
                window.location.href = `/esma`;
            }
        }
    };
}
</script>
