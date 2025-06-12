<!-- Download CTA -->
<section class="py-20 bg-gradient-to-r from-pink-500 via-pink-500 to-blue-500 relative overflow-hidden">
    <!-- Background patterns -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="4"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
    
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none relative z-10">
        <div class="text-center text-white">
            <h2 class="text-4xl lg:text-6xl font-bold mb-6">
                <?php echo $lang['downloadCTATitle']; ?>
            </h2>
            <p class="text-xl lg:text-2xl mb-12 opacity-90 max-w-3xl mx-auto">
                <?php echo $lang['downloadCTASubtitle']; ?>
            </p>
            
            <!-- Download buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-12">
                <a href="<?php echo GOOGLE_PLAY_URL; ?>" 
                   class="inline-flex items-center px-8 py-4 bg-white text-pink-500 rounded-full hover:bg-gray-100 transition-all duration-300 transform hover:scale-105 text-lg font-semibold shadow-2xl">
                    <i data-lucide="smartphone" class="w-6 h-6 mr-3"></i>
                    <?php echo $lang['downloadApp']; ?>
                </a>
                <a href="#features" 
                   class="inline-flex items-center px-8 py-4 border-2 border-white text-white rounded-full hover:bg-white hover:text-pink-500 transition-all duration-300 text-lg font-semibold">
                    <i data-lucide="info" class="w-6 h-6 mr-3"></i>
                    <?php echo $lang['learnMore']; ?>
                </a>
            </div>
            
            <!-- App stats -->
            <div class="grid grid-cols-3 gap-8 max-w-md mx-auto">
                <div class="text-center">
                    <div class="text-3xl lg:text-4xl font-bold mb-2"><?php echo APP_DOWNLOADS; ?></div>
                    <div class="text-sm opacity-80"><?php echo $lang['downloads']; ?></div>
                </div>
                <div class="text-center">
                    <div class="text-3xl lg:text-4xl font-bold mb-2"><?php echo APP_RATING; ?></div>
                    <div class="text-sm opacity-80"><?php echo $lang['rating']; ?></div>
                </div>
                <div class="text-center">
                    <div class="text-3xl lg:text-4xl font-bold mb-2">FREE</div>
                    <div class="text-sm opacity-80"><?php echo $lang['price']; ?></div>
                </div>
            </div>
        </div>
    </div>
</section>
