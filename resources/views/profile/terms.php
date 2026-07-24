<?php $hideNav = true; ?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-24">

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4 sticky top-0 z-30">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <a href="/profil/hakkinda" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('terms_of_use'); ?></h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 space-y-5">

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('acceptance'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Huzur Vakti uygulamasını kullanarak bu şartları kabul etmiş sayılırsınız.
                    Bu şartları kabul etmiyorsanız, uygulamayı kullanmamalısınız.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('license'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Bu uygulama kişisel ve ticari olmayan kullanım için lisanslanmıştır.
                    Uygulamayı kopyalamak, değiştirmek veya dağıtmak yasaktır.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('content'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Kur'an-ı Kerim metinleri Diyanet İşleri Başkanlığı kaynaklarından alınmıştır.
                    Hadis ve dua içerikleri güvenilir İslam kaynaklarından derlenmiştir.
                    İçeriklerde oluşabilecek hatalardan sorumlu tutulamayız.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('disclaimer'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Uygulama "olduğu gibi" sunulmaktadır. Namaz vakitleri tahminidir ve
                    gerçek vakitlerle küçük farklılıklar olabilir. Dini sorularınız için
                    yetkili din adamlarına danışmanızı öneririz.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('account_responsibility'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Hesabınızın güvenliği sizin sorumluluğunuzdadır. Şifrenizi kimseyle
                    paylaşmamalısınız. Hesabınızda yapılacak işlemlerden siz sorumlusunuz.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('changes'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Bu şartları istediğimiz zaman değiştirme hakkını saklı tutarız.
                    Değişiklikler uygulamayı kullandığınız anda geçerli olur.
                </p>
            </div>

            <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                <p class="text-xs text-gray-400 dark:text-gray-500">Son güncelleme: 1 Temmuz 2026</p>
            </div>

        </div>
    </div>
</div>
