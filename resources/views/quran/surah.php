<div x-cloak x-data="quranSurah({
    readVerses: <?php echo json_encode(array_map('intval', $readVerses)); ?>,
    totalCount: <?php echo (int) $totalVerses; ?>,
    readCount: <?php echo (int) $readCount; ?>,
    surahId: <?php echo (int) $surah['id']; ?>
})">

    <!-- Sticky Header -->
    <header class="sticky top-0 z-50 transition-all duration-300 backdrop-blur-md"
        :class="{'bg-white/90 border-b border-gray-100': theme === 'light', 'bg-gray-900/90 border-b border-gray-800': theme === 'dark', 'bg-amber-50/90 border-b border-amber-100': theme === 'sepia'}">
        <div class="max-w-4xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="/kuran" class="w-10 h-10 flex items-center justify-center rounded-xl transition-colors"
                :class="{'hover:bg-gray-100 text-gray-600': theme === 'light', 'hover:bg-gray-800 text-gray-400': theme === 'dark', 'hover:bg-amber-100 text-amber-700': theme === 'sepia'}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="text-center">
                <h1 class="font-bold text-base leading-tight transition-colors"
                    :class="{'text-gray-800': theme === 'light', 'text-white': theme === 'dark', 'text-amber-900': theme === 'sepia'}">
                    <?php echo e($surah['turkish_name']); ?>
                </h1>
                <p class="text-[11px] leading-tight transition-colors"
                    :class="{'text-gray-400': theme === 'light', 'text-gray-500': theme === 'dark', 'text-amber-600': theme === 'sepia'}">
                    <span x-text="readCount + '/' + totalCount"></span> ayet
                </p>
            </div>
            <button @click="showSettings = !showSettings" class="w-10 h-10 flex items-center justify-center rounded-xl transition-colors"
                :class="{'hover:bg-gray-100 text-gray-600': theme === 'light', 'hover:bg-gray-800 text-gray-400': theme === 'dark', 'hover:bg-amber-100 text-amber-700': theme === 'sepia'}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </button>
        </div>
    </header>

    <!-- Settings Panel -->
    <div x-show="showSettings" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="showSettings = false"
        class="sticky top-14 z-40 border-b shadow-lg"
        :class="{'bg-gray-50 border-gray-100': theme === 'light', 'bg-gray-800 border-gray-700': theme === 'dark', 'bg-amber-50 border-amber-100': theme === 'sepia'}">
        <div class="max-w-4xl mx-auto px-4 py-4 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium" :class="{'text-gray-600': theme === 'light', 'text-gray-300': theme === 'dark', 'text-amber-800': theme === 'sepia'}">Yazi Boyutu</span>
                <div class="flex items-center gap-3">
                    <button @click="fontSize = Math.max(14, fontSize - 2)" class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold transition-colors" :class="{'bg-gray-200 text-gray-600 hover:bg-gray-300': theme === 'light', 'bg-gray-700 text-gray-300 hover:bg-gray-600': theme === 'dark', 'bg-amber-200 text-amber-700 hover:bg-amber-300': theme === 'sepia'}">A-</button>
                    <span class="text-sm font-mono w-8 text-center" :class="{'text-gray-700': theme === 'light', 'text-gray-200': theme === 'dark', 'text-amber-900': theme === 'sepia'}" x-text="fontSize"></span>
                    <button @click="fontSize = Math.min(36, fontSize + 2)" class="w-8 h-8 rounded-lg flex items-center justify-center font-bold transition-colors" :class="{'bg-gray-200 text-gray-600 hover:bg-gray-300': theme === 'light', 'bg-gray-700 text-gray-300 hover:bg-gray-600': theme === 'dark', 'bg-amber-200 text-amber-700 hover:bg-amber-300': theme === 'sepia'}">A+</button>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium" :class="{'text-gray-600': theme === 'light', 'text-gray-300': theme === 'dark', 'text-amber-800': theme === 'sepia'}">Tema</span>
                <div class="flex items-center gap-2">
                    <button @click="theme = 'light'; localStorage.setItem('quranTheme','light')" class="w-8 h-8 rounded-full border-2 transition-all duration-200" :class="theme === 'light' ? 'border-emerald-500 ring-2 ring-emerald-200' : 'border-gray-300 hover:border-gray-400'" style="background: #ffffff;"></button>
                    <button @click="theme = 'dark'; localStorage.setItem('quranTheme','dark')" class="w-8 h-8 rounded-full border-2 transition-all duration-200" :class="theme === 'dark' ? 'border-emerald-500 ring-2 ring-emerald-800' : 'border-gray-600 hover:border-gray-500'" style="background: #1f2937;"></button>
                    <button @click="theme = 'sepia'; localStorage.setItem('quranTheme','sepia')" class="w-8 h-8 rounded-full border-2 transition-all duration-200" :class="theme === 'sepia' ? 'border-emerald-500 ring-2 ring-emerald-200' : 'border-amber-300 hover:border-amber-400'" style="background: #fef3c7;"></button>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium" :class="{'text-gray-600': theme === 'light', 'text-gray-300': theme === 'dark', 'text-amber-800': theme === 'sepia'}">Okunus</span>
                <button @click="showTranslit = !showTranslit" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200" :class="showTranslit ? 'bg-emerald-500' : 'bg-gray-300'">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200" :class="showTranslit ? 'translate-x-6' : 'translate-x-1'"></span>
                </button>
            </div>
        </div>
    </div>

    <main class="max-w-4xl mx-auto px-4 pt-6 pb-24 space-y-6">
        <!-- Surah Info -->
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-2 leading-normal transition-colors" :class="{'text-gray-800': theme === 'light', 'text-white': theme === 'dark', 'text-amber-900': theme === 'sepia'}">
                <?php echo e($surah['arabic_name']); ?>
            </h1>
            <h2 class="text-lg font-semibold transition-colors" :class="{'text-emerald-600': theme === 'light', 'text-emerald-400': theme === 'dark', 'text-emerald-700': theme === 'sepia'}">
                <?php echo e($surah['turkish_name']); ?>
            </h2>
            <div class="flex items-center justify-center gap-2 mt-2 text-sm transition-colors" :class="{'text-gray-400': theme === 'light', 'text-gray-500': theme === 'dark', 'text-amber-600': theme === 'sepia'}">
                <span><?php echo e($surah['verse_count']); ?> ayet</span>
                <span class="w-1 h-1 rounded-full bg-current"></span>
                <span><?php echo e(ucfirst($surah['revelation_type'])); ?></span>
            </div>

            <!-- Progress -->
            <div class="mt-5 max-w-[200px] mx-auto">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <div class="relative w-12 h-12">
                        <svg class="w-12 h-12 -rotate-90" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.5" fill="none" stroke-width="2.5" :class="{'stroke-gray-200': theme === 'light', 'stroke-gray-700': theme === 'dark', 'stroke-amber-200': theme === 'sepia'}"/>
                            <circle cx="18" cy="18" r="15.5" fill="none" stroke-width="2.5" stroke-linecap="round" class="stroke-emerald-500 transition-all duration-700 ease-out" :stroke-dasharray="97.4" :stroke-dashoffset="97.4 - (97.4 * (totalCount > 0 ? readCount / totalCount : 0))"/>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-[10px] font-bold" :class="{'text-gray-700': theme === 'light', 'text-gray-200': theme === 'dark', 'text-amber-900': theme === 'sepia'}">
                            <span x-text="totalCount > 0 ? Math.round(readCount / totalCount * 100) : 0"></span>%
                        </span>
                    </div>
                </div>
                <button @click="toggleAll()" class="w-full py-2 rounded-xl text-sm font-medium transition-all duration-200" :class="readCount >= totalCount ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-emerald-500 text-white hover:bg-emerald-600 shadow-sm shadow-emerald-200'">
                    <span x-text="readCount >= totalCount ? 'Isaretleri Kaldir' : 'Tumunu Okundu'"></span>
                </button>
            </div>
        </div>

        <!-- Bismillah -->
        <?php if ($surah['number'] != 1 && $surah['number'] != 9): ?>
        <div class="text-center py-3 border-b transition-colors" :class="{'border-gray-100': theme === 'light', 'border-gray-800': theme === 'dark', 'border-amber-100': theme === 'sepia'}">
            <p class="leading-loose transition-colors" :style="'font-size:' + fontSize + 'px'" :class="{'text-gray-800': theme === 'light', 'text-white': theme === 'dark', 'text-amber-900': theme === 'sepia'}">
                بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ
            </p>
        </div>
        <?php endif; ?>

        <!-- Verses -->
        <div class="space-y-4">
            <?php foreach ($verses as $verse): ?>
            <div id="verse-<?php echo e($verse['verse_number']); ?>" class="rounded-2xl p-4 transition-all duration-300 border-2"
                :class="isRead(<?php echo e($verse['verse_number']); ?>)
                    ? (theme === 'dark' ? 'bg-emerald-900/30 border-emerald-600' : theme === 'sepia' ? 'bg-amber-50 border-amber-400' : 'bg-emerald-50 border-emerald-400')
                    : (theme === 'light' ? 'bg-white border-gray-100' : theme === 'dark' ? 'bg-gray-800 border-gray-700' : 'bg-white border-amber-100')">

                <!-- Verse Number -->
                <div class="flex items-center justify-between mb-3">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300"
                        :class="isRead(<?php echo e($verse['verse_number']); ?>)
                            ? 'bg-emerald-500 text-white shadow-md'
                            : (theme === 'light' ? 'bg-emerald-100 text-emerald-700' : theme === 'dark' ? 'bg-emerald-900 text-emerald-300' : 'bg-amber-100 text-amber-700')">
                        <template x-if="isRead(<?php echo e($verse['verse_number']); ?>)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="!isRead(<?php echo e($verse['verse_number']); ?>)">
                            <span><?php echo e($verse['verse_number']); ?></span>
                        </template>
                    </div>
                    <div x-show="isRead(<?php echo e($verse['verse_number']); ?>)" x-transition class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-emerald-500 text-white">Okundu</div>
                </div>

                <!-- Arabic Text -->
                <p class="text-right leading-loose mb-3 transition-colors duration-300" :style="'font-size:' + (fontSize + 4) + 'px'"
                    :class="isRead(<?php echo e($verse['verse_number']); ?>) ? (theme === 'dark' ? 'text-emerald-200' : 'text-emerald-800') : (theme === 'light' ? 'text-gray-800' : theme === 'dark' ? 'text-white' : 'text-amber-900')">
                    <?php echo e($verse['arabic']); ?>
                </p>

                <!-- Transliteration -->
                <?php if (!empty($verse['transliteration'])): ?>
                <p x-show="showTranslit" x-transition class="text-sm italic leading-relaxed mb-3 pl-3 border-l-2 transition-colors duration-300"
                    :style="'font-size:' + (fontSize - 2) + 'px'"
                    :class="{'border-gray-200 text-gray-400': theme === 'light', 'border-gray-600 text-gray-500': theme === 'dark', 'border-amber-200 text-amber-600': theme === 'sepia'}">
                    <?php echo e($verse['transliteration']); ?>
                </p>
                <?php endif; ?>

                <!-- Translation -->
                <p class="text-sm leading-relaxed pl-3 border-l-2 transition-colors duration-300"
                    :style="'font-size:' + (fontSize - 2) + 'px'"
                    :class="isRead(<?php echo e($verse['verse_number']); ?>) ? (theme === 'dark' ? 'border-emerald-500 text-emerald-300' : 'border-emerald-500 text-emerald-700') : (theme === 'light' ? 'border-gray-200 text-gray-600' : theme === 'dark' ? 'border-gray-600 text-gray-300' : 'border-amber-200 text-amber-800')">
                    <?php echo e($verse['translation']); ?>
                </p>

                <!-- Read Button (Bottom of each verse) -->
                <div class="mt-4 pt-3 border-t transition-colors" :class="{'border-gray-100': theme === 'light', 'border-gray-700': theme === 'dark', 'border-amber-100': theme === 'sepia'}">
                    <template x-if="!isRead(<?php echo e($verse['verse_number']); ?>)">
                        <button @click.stop="markAndAsk(<?php echo e($verse['verse_number']); ?>)"
                            class="w-full py-2.5 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200 bg-emerald-500 text-white hover:bg-emerald-600 shadow-sm shadow-emerald-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Okundu Isaretle
                        </button>
                    </template>
                    <template x-if="isRead(<?php echo e($verse['verse_number']); ?>)">
                        <button @click.stop="unmarkVerse(<?php echo e($verse['verse_number']); ?>)"
                            class="w-full py-2.5 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200"
                            :class="{'bg-gray-100 text-gray-500 hover:bg-gray-200': theme === 'light', 'bg-gray-700 text-gray-400 hover:bg-gray-600': theme === 'dark', 'bg-amber-100 text-amber-600 hover:bg-amber-200': theme === 'sepia'}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Isareti Kaldir
                        </button>
                    </template>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Continue Reading Floating Button -->
    <div x-show="getLastReadVerse() > 0 && readCount < totalCount" x-transition
        class="fixed bottom-20 left-1/2 -translate-x-1/2 z-50">
        <button @click="continueReading()"
            class="flex items-center gap-2 px-5 py-3 rounded-2xl text-sm font-semibold shadow-2xl transition-all duration-300 hover:scale-105 active:scale-95"
            :class="{'bg-emerald-600 text-white shadow-emerald-300': theme === 'light', 'bg-emerald-500 text-white shadow-emerald-900': theme === 'dark', 'bg-emerald-700 text-white shadow-amber-300': theme === 'sepia'}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            Kaldigin Yerden Devam Et
            <span class="text-emerald-200 text-xs">(Ayet <span x-text="getLastReadVerse() + 1"></span>)</span>
        </button>
    </div>

    <!-- Next Verse Prompt (Toast) -->
    <div x-show="showNextPrompt" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-20 left-4 right-4 z-50 max-w-md mx-auto">
        <div class="rounded-2xl p-4 shadow-2xl border-2"
            :class="{'bg-white border-gray-200': theme === 'light', 'bg-gray-800 border-gray-700': theme === 'dark', 'bg-amber-50 border-amber-200': theme === 'sepia'}">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold" :class="{'text-gray-800': theme === 'light', 'text-white': theme === 'dark', 'text-amber-900': theme === 'sepia'}">
                        Ayet okundu olarak isaretlendi
                    </p>
                    <p class="text-xs mt-0.5" :class="{'text-gray-500': theme === 'light', 'text-gray-400': theme === 'dark', 'text-amber-600': theme === 'sepia'}">
                        Sonraki ayete gecmek ister misin?
                    </p>
                </div>
            </div>
            <div class="flex gap-2 mt-3">
                <button @click="showNextPrompt = false"
                    class="flex-1 py-2 rounded-xl text-sm font-medium transition-colors"
                    :class="{'bg-gray-100 text-gray-600 hover:bg-gray-200': theme === 'light', 'bg-gray-700 text-gray-300 hover:bg-gray-600': theme === 'dark', 'bg-amber-100 text-amber-700 hover:bg-amber-200': theme === 'sepia'}">
                    Hayir
                </button>
                <button @click="goToNextVerse()"
                    class="flex-1 py-2 rounded-xl text-sm font-semibold bg-emerald-500 text-white hover:bg-emerald-600 transition-colors shadow-sm">
                    Tamam
                </button>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="fixed bottom-0 left-0 right-0 z-40 border-t backdrop-blur-md"
        :class="{'bg-white/90 border-gray-100': theme === 'light', 'bg-gray-900/90 border-gray-800': theme === 'dark', 'bg-amber-50/90 border-amber-100': theme === 'sepia'}">
        <div class="max-w-4xl mx-auto px-4 h-14 flex items-center justify-between">
            <?php if ($prevSurah): ?>
                <a href="/kuran/sure/<?php echo e($prevSurah['number']); ?>" class="flex items-center gap-2 px-3 py-2 rounded-xl transition-colors"
                    :class="{'hover:bg-gray-100 text-gray-600': theme === 'light', 'hover:bg-gray-800 text-gray-400': theme === 'dark', 'hover:bg-amber-100 text-amber-700': theme === 'sepia'}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span class="text-sm font-medium hidden sm:inline"><?php echo e($prevSurah['turkish_name']); ?></span>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>
            <a href="/kuran" class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-medium transition-colors"
                :class="{'hover:bg-gray-100 text-gray-500': theme === 'light', 'hover:bg-gray-800 text-gray-400': theme === 'dark', 'hover:bg-amber-100 text-amber-600': theme === 'sepia'}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                Sureler
            </a>
            <?php if ($nextSurah): ?>
                <a href="/kuran/sure/<?php echo e($nextSurah['number']); ?>" class="flex items-center gap-2 px-3 py-2 rounded-xl transition-colors"
                    :class="{'hover:bg-gray-100 text-gray-600': theme === 'light', 'hover:bg-gray-800 text-gray-400': theme === 'dark', 'hover:bg-amber-100 text-amber-700': theme === 'sepia'}">
                    <span class="text-sm font-medium hidden sm:inline"><?php echo e($nextSurah['turkish_name']); ?></span>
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

    function quranSurah(config) {
        return {
            fontSize: parseInt(localStorage.getItem('font_size')) || 20,
            theme: localStorage.getItem('quranTheme') || 'light',
            showSettings: false,
            showTranslit: true,
            showNextPrompt: false,
            lastMarkedVerse: null,
            surahId: config.surahId,
            readVerses: new Set(config.readVerses),
            readCount: config.readCount,
            totalCount: config.totalCount,

            isRead(verseNumber) {
                return this.readVerses.has(verseNumber);
            },

            getLastReadVerse() {
                let max = 0;
                this.readVerses.forEach(v => { if (v > max) max = v; });
                return max;
            },

            continueReading() {
                const lastRead = this.getLastReadVerse();
                const nextVerse = lastRead + 1;
                if (nextVerse <= this.totalCount) {
                    const el = document.getElementById('verse-' + nextVerse);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        el.classList.add('ring-2', 'ring-emerald-400', 'ring-offset-2');
                        setTimeout(() => el.classList.remove('ring-2', 'ring-emerald-400', 'ring-offset-2'), 2000);
                    }
                }
            },

            sendReadRequest(verseNumber, markAsRead) {
                return fetch('/api/v1/quran/read', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ surah_id: this.surahId, verse_number: verseNumber }),
                    credentials: 'same-origin'
                }).then(r => r.json());
            },

            markAndAsk(verseNumber) {
                if (!document.cookie.includes('session_id') && !localStorage.getItem('token')) return;

                this.sendReadRequest(verseNumber, true).then(data => {
                    if (data.success && data.data.read) {
                        this.readVerses.add(verseNumber);
                        this.readCount++;
                        this.lastMarkedVerse = verseNumber;

                        if (verseNumber < this.totalCount) {
                            this.showNextPrompt = true;
                        }
                    }
                }).catch(err => console.error(err));
            },

            unmarkVerse(verseNumber) {
                if (!document.cookie.includes('session_id') && !localStorage.getItem('token')) return;

                this.sendReadRequest(verseNumber, false).then(data => {
                    if (data.success) {
                        this.readVerses.delete(verseNumber);
                        this.readCount = Math.max(0, this.readCount - 1);
                    }
                }).catch(err => console.error(err));
            },

            goToNextVerse() {
                this.showNextPrompt = false;
                const nextNum = this.lastMarkedVerse + 1;
                if (nextNum <= this.totalCount) {
                    const el = document.getElementById('verse-' + nextNum);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        el.classList.add('ring-2', 'ring-emerald-400', 'ring-offset-2');
                        setTimeout(() => el.classList.remove('ring-2', 'ring-emerald-400', 'ring-offset-2'), 1500);
                    }
                }
            },

            toggleAll() {
                if (!document.cookie.includes('session_id') && !localStorage.getItem('token')) return;

                fetch('/api/v1/quran/read-all', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ surah_id: this.surahId }),
                    credentials: 'same-origin'
                }).then(r => r.json()).then(data => {
                    if (data.success) {
                        if (data.data.read) {
                            for (let i = 1; i <= this.totalCount; i++) this.readVerses.add(i);
                            this.readCount = this.totalCount;
                        } else {
                            this.readVerses.clear();
                            this.readCount = 0;
                        }
                    }
                }).catch(err => console.error(err));
            }
        };
    }
</script>
