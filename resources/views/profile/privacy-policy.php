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
            <h1 class="text-lg font-bold text-gray-800 dark:text-white"><?php echo __('privacy_policy'); ?></h1>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 space-y-5">

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('collected_data'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Huzur Vakti uygulaması aşağıdaki verileri toplar:
                </p>
                <ul class="mt-2 space-y-1 text-sm text-gray-600 dark:text-gray-300 list-disc list-inside">
                    <li>Ad, e-posta adresi ve telefon numarası</li>
                    <li>Namaz vakitleri tercihleri ve konum bilgisi</li>
                    <li>Kur'an okuma geçmişi ve ilerleme verileri</li>
                    <li>Tesbih ve hatim oturum verileri</li>
                    <li>Uygulama kullanım istatistikleri (anonim)</li>
                </ul>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('data_usage'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Toplanan veriler yalnızca aşağıdaki amaçlarla kullanılır:
                </p>
                <ul class="mt-2 space-y-1 text-sm text-gray-600 dark:text-gray-300 list-disc list-inside">
                    <li>Kişiselleştirilmiş namaz vakiti bildirimleri göndermek</li>
                    <li>Kur'an okuma ve hatim ilerlemesini takip etmek</li>
                    <li>Uygulama deneyimini geliştirmek</li>
                    <li>Teknik destek sağlamak</li>
                </ul>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('data_security'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Verileriniz endüstri standartlarına uygun güvenlik önlemleriyle korunur. Şifreleriniz
                    Argon2ID algoritması ile şifrelenerek saklanır. Kişisel verileriniz üçüncü taraflarla
                    paylaşılmaz veya satılmaz.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('cookies'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Oturum yönetimi için cookie kullanılır. Reklam veya analitik çerez kullanılmaz.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('your_rights'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Kişisel verilerinizi görüntüleme, güncelleme veya silme hakkına sahipsiniz.
                    Hesabınızı silerek tüm verilerinizin kalıcı olarak silinmesini talep edebilirsiniz.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-2"><?php echo __('contact'); ?></h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Gizlilik politikamızla ilgili sorularınız için
                    <a href="/profil/geri-bildirim" class="text-emerald-600 dark:text-emerald-400 underline">geri bildirim</a>
                    formumuz üzerinden bize ulaşabilirsiniz.
                </p>
            </div>

            <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                <p class="text-xs text-gray-400 dark:text-gray-500">Son güncelleme: 1 Temmuz 2026</p>
            </div>

        </div>
    </div>
</div>
