<!-- Navigation -->
<nav class="fixed top-0 w-full z-50 bg-white/95 backdrop-blur-md shadow-lg transition-all duration-300">
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <a href="<?php echo langUrl('/'); ?>" class="flex items-center hover:opacity-80 transition-opacity">
                    <img src="/assets/images/logo.png" alt="FaceDia Logo" class="h-10 w-auto">
                    <span class="ml-3 text-xl font-bold text-gray-800"><?php echo SITE_NAME; ?></span>
                </a>
            </div><!-- Desktop Menu -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="<?php echo langUrl('/'); ?>" 
                       class="text-gray-700 hover:text-pink-500 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        🏠 <?php echo $lang['homeMenu'] ?? 'Home'; ?>
                    </a>
                    <a href="<?php echo langUrl('/about'); ?>" 
                       class="text-gray-700 hover:text-pink-500 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        👥 <?php echo $lang['aboutUs'] ?? 'About'; ?>
                    </a>
                    <a href="<?php echo langUrl('/features'); ?>" 
                       class="text-gray-700 hover:text-pink-500 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        ⚡ <?php echo $lang['featuresMenu'] ?? 'Features'; ?>
                    </a>
                    <a href="<?php echo langUrl('/screenshots'); ?>" 
                       class="text-gray-700 hover:text-pink-500 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        📱 <?php echo $lang['screenshotsMenu'] ?? 'Screenshots'; ?>
                    </a>                    <a href="<?php echo langUrl('/contact'); ?>" 
                       class="text-gray-700 hover:text-pink-500 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        📞 <?php echo $lang['contactMenu'] ?? 'Contact'; ?>
                    </a>
                </div>
            </div>
            
            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button type="button" class="text-gray-700 hover:text-pink-500" id="mobile-menu-button">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>      <!-- Mobile menu -->
    <div class="md:hidden hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 bg-white shadow-lg">
            <a href="<?php echo langUrl('/'); ?>" 
               class="text-gray-700 hover:text-pink-500 block px-3 py-2 rounded-md text-base font-medium">
                🏠 <?php echo $lang['homeMenu'] ?? 'Home'; ?>
            </a>
            <a href="<?php echo langUrl('/about'); ?>" 
               class="text-gray-700 hover:text-pink-500 block px-3 py-2 rounded-md text-base font-medium">
                👥 <?php echo $lang['aboutUs'] ?? 'About'; ?>
            </a>
            <a href="<?php echo langUrl('/features'); ?>" 
               class="text-gray-700 hover:text-pink-500 block px-3 py-2 rounded-md text-base font-medium">
                ⚡ <?php echo $lang['featuresMenu'] ?? 'Features'; ?>
            </a>
            <a href="<?php echo langUrl('/screenshots'); ?>" 
               class="text-gray-700 hover:text-pink-500 block px-3 py-2 rounded-md text-base font-medium">
                📱 <?php echo $lang['screenshotsMenu'] ?? 'Screenshots'; ?>
            </a>            <a href="<?php echo langUrl('/contact'); ?>" 
               class="text-gray-700 hover:text-pink-500 block px-3 py-2 rounded-md text-base font-medium">
                📞 <?php echo $lang['contactMenu'] ?? 'Contact'; ?>
            </a>
        </div>
    </div>
</nav>

<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });
</script>
