<div class="min-h-screen flex flex-col items-center justify-center px-4 py-8 bg-gray-50 dark:bg-gray-900" x-data="forgotPasswordForm()">

    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-8">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-600 rounded-full mb-4 shadow-lg">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-emerald-800">Huzur Vakti</h1>
            <p class="text-emerald-600 mt-1">Huzurlu bir gün için</p>
        </div>

        <!-- Forgot Password Card -->
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <!-- Back Button -->
                <a href="/giris" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 mb-6 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Giriş Yap'a Dön
                </a>

                <h2 class="text-2xl font-semibold text-gray-800 text-center mb-2">Şifremi Unuttum</h2>
                <p class="text-gray-500 text-center text-sm mb-6">
                    E-posta adresinizi girin, size şifre sıfırlama bağlantısı göndereceğiz.
                </p>

                <!-- Success Message -->
                <?php if(isset($success) && $success): ?>
                <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-emerald-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-emerald-700 text-sm">Sıfırlama bağlantısı e-posta adresinize gönderildi.</span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Error Display -->
                <?php if(isset($errors) && !empty($errors)): ?>
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-red-700 text-sm"><?php echo e(implode(' ', array_map(fn($e) => is_array($e) ? implode(' ', $e) : $e, $errors))); ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <form action="/sifremi-sifirla" method="POST" x-on:submit="loading = true">
                    <!-- CSRF Token -->
                    <input type="hidden" name="_token" value="<?php echo e($csrf_token); ?>">

                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">E-posta Adresi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors"
                                placeholder="ornek@email.com"
                                x-model="email"
                            >
                        </div>
                        <template x-if="email && !email.includes('@')">
                            <p class="mt-1 text-sm text-red-500">Geçerli bir e-posta adresi giriniz</p>
                        </template>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center"
                        :class="{ 'opacity-75 cursor-not-allowed': loading }"
                        :disabled="loading"
                    >
                        <svg x-show="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span x-text="loading ? 'Gönderiliyor...' : 'Sıfırlama Bağlantısı Gönder'"></span>
                    </button>
                </form>

                <!-- Help Text -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-gray-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm text-gray-600">
                            E-posta adresinize gönderilen bağlantı 24 saat geçerlidir. Gelen kutunuzda göremiyorsanız spam klasörünü kontrol edin.
                        </p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">veya</span>
                    </div>
                </div>

                <!-- Register Link -->
                <p class="text-center text-gray-600">
                    Hesabın yok mu?
                    <a href="/kayit" class="text-emerald-600 hover:text-emerald-700 font-semibold">Kayıt Ol</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function forgotPasswordForm() {
            return {
                email: '',
                loading: false
            };
        }
    </script>
</div>
