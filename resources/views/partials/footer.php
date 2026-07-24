<!-- Footer -->
<footer class="bg-white border-t border-gray-200 mt-12">
    <div class="max-w-lg mx-auto px-4 py-8">

        <!-- Logo & Description -->
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center mb-3 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h3 class="font-poppins font-bold text-lg text-primary"><?php echo __('app_name'); ?></h3>
            <p class="text-sm text-gray-500 mt-1 max-w-xs"><?php echo __('app_tagline'); ?></p>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <h4 class="font-semibold text-sm text-gray-700 mb-3"><?php echo __('explore'); ?></h4>
                <ul class="space-y-2">
                    <li><a href="/namaz" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('prayer_times'); ?></a></li>
                    <li><a href="/kuran" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('quran'); ?></a></li>
                    <li><a href="/dualar" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('duas'); ?></a></li>
                    <li><a href="/hadis" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('hadiths'); ?></a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-sm text-gray-700 mb-3"><?php echo __('app'); ?></h4>
                <ul class="space-y-2">
                    <li><a href="/profil" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('profile'); ?></a></li>
                    <li><a href="/ayarlar" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('settings'); ?></a></li>
                    <li><a href="/bildirimler" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('notifications'); ?></a></li>
                    <li><a href="/iletisim" class="text-sm text-gray-500 hover:text-primary transition-colors duration-200"><?php echo __('contact'); ?></a></li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-100 pt-4">
            <div class="flex flex-col sm:flex-row items-center justify-between space-y-2 sm:space-y-0">
                <p class="text-xs text-gray-400">&copy; <?php echo date('Y'); ?> Huzur Vakti. <?php echo __('all_rights_reserved'); ?></p>
                <div class="flex items-center space-x-1 text-xs text-gray-400">
                    <span><?php echo __('developer'); ?>:</span>
                    <a href="#" class="text-secondary hover:text-secondary-dark transition-colors duration-200 font-medium">Huzur Vakti Ekibi</a>
                </div>
            </div>
        </div>

    </div>
</footer>
