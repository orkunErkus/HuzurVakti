<div x-data="quranJuz({ readVerses: <?php echo json_encode($readVerses); ?> })">

    <header class="bg-gradient-to-r from-emerald-700 to-emerald-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="/kuran" class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Geri
            </a>
            <h1 class="text-lg font-bold">Cuz <?php echo e($juzNumber); ?></h1>
            <div class="flex items-center gap-1">
                <button @click="fontSize = Math.max(16, fontSize - 2)" class="p-1.5 rounded-lg bg-white/20 text-sm font-bold">A-</button>
                <button @click="fontSize = Math.min(36, fontSize + 2)" class="p-1.5 rounded-lg bg-white/20 text-sm font-bold">A+</button>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6 pb-24">
        <?php if (empty($verses)): ?>
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <p class="text-gray-500 text-lg">Bu cuz icin veri bulunamadi.</p>
                <p class="text-gray-400 text-sm mt-1">Kuran veritabani henuz yuklenmemis olabilir.</p>
            </div>
        <?php else: ?>
            <?php foreach ($surahsInJuz as $surahGroup): ?>
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-5 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                <?php echo e($surahGroup['surah']['number']); ?>
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-lg"><?php echo e($surahGroup['surah']['turkish_name']); ?></h3>
                                <p class="text-emerald-100 text-xs"><?php echo e($surahGroup['surah']['latin_name']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="space-y-3">
                            <?php foreach ($surahGroup['verses'] as $verse): ?>
                                <div class="rounded-xl p-3 transition-all duration-200 cursor-pointer border-2"
                                    @click="toggleVerse(<?php echo e($verse['surah_id']); ?>, <?php echo e($verse['verse_number']); ?>)"
                                    :class="isRead(<?php echo e($verse['surah_id']); ?>, <?php echo e($verse['verse_number']); ?>)
                                        ? 'bg-emerald-50 border-emerald-400'
                                        : 'bg-white border-gray-100 hover:border-emerald-200'">
                                    <div class="flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-xs font-bold transition-all duration-300"
                                            :class="isRead(<?php echo e($verse['surah_id']); ?>, <?php echo e($verse['verse_number']); ?>)
                                                ? 'bg-emerald-500 text-white'
                                                : 'bg-emerald-100 text-emerald-700'">
                                            <template x-if="isRead(<?php echo e($verse['surah_id']); ?>, <?php echo e($verse['verse_number']); ?>)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </template>
                                            <template x-if="!isRead(<?php echo e($verse['surah_id']); ?>, <?php echo e($verse['verse_number']); ?>)">
                                                <span><?php echo e($verse['verse_number']); ?></span>
                                            </template>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-right leading-loose mb-1" :style="'font-size: ' + fontSize + 'px'">
                                                <?php echo e($verse['arabic']); ?>
                                            </p>
                                            <?php if (!empty($verse['transliteration'])): ?>
                                            <p x-show="showTranslit" x-transition class="text-xs italic text-gray-400 mb-1" :style="'font-size: ' + (fontSize - 4) + 'px'">
                                                <?php echo e($verse['transliteration']); ?>
                                            </p>
                                            <?php endif; ?>
                                            <p class="text-gray-600 text-sm leading-relaxed"><?php echo e($verse['translation']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <!-- Navigation -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-3 z-50">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <?php if ($prevJuz): ?>
                <a href="/kuran/cuz/<?php echo e($prevJuz); ?>" class="flex items-center gap-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-xl font-medium text-sm hover:bg-emerald-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Cuz <?php echo e($prevJuz); ?>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>

            <?php if ($nextJuz): ?>
                <a href="/kuran/cuz/<?php echo e($nextJuz); ?>" class="flex items-center gap-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-xl font-medium text-sm hover:bg-emerald-200 transition">
                    Cuz <?php echo e($nextJuz); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('quranTheme', localStorage.getItem('quranTheme') || 'light');
    });

    function quranJuz(config) {
        return {
            fontSize: parseInt(localStorage.getItem('font_size')) || 22,
            theme: localStorage.getItem('quranTheme') || 'light',
            showTranslit: true,
            readVerses: new Set(Object.keys(config.readVerses).map(k => config.readVerses[k])),

            isRead(surahId, verseNumber) {
                return this.readVerses.has(surahId + '-' + verseNumber);
            },

            toggleVerse(surahId, verseNumber) {
                if (!document.cookie.includes('session_id') && !localStorage.getItem('token')) return;

                fetch('/api/v1/quran/read', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ surah_id: surahId, verse_number: verseNumber }),
                    credentials: 'same-origin'
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        const key = surahId + '-' + verseNumber;
                        if (data.data.read) {
                            this.readVerses.add(key);
                        } else {
                            this.readVerses.delete(key);
                        }
                    }
                })
                .catch(err => console.error(err));
            }
        };
    }
</script>
