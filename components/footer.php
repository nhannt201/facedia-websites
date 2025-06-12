<!-- Footer -->
<footer class="bg-gray-900 text-white py-16">
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center mb-6">
                    <img src="/assets/images/logo.png" alt="FaceDia Logo" class="h-12 w-auto">
                    <span class="ml-3 text-2xl font-bold text-white"><?php echo SITE_NAME; ?></span>
                </div>                <p class="text-gray-300 mb-6 max-w-md">
                    <?php echo $lang['siteDescription'] ?? 'Diagnose facial skin problems and acne types using advanced AI technology. Get personalized treatment recommendations with FaceDia.'; ?>
                </p>
                  <!-- Contact Info -->
                <div class="space-y-3 mb-6">
                    <div class="flex items-center text-gray-300">
                        <span class="w-5 h-5 mr-3">📧</span>
                        <div>
                            <div><a href="mailto:contact@facedia.com" class="hover:text-white transition-colors">contact@facedia.com</a></div>
                        </div>
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-5 h-5 mr-3">📍</span>
                        <span><?php echo DEVELOPER_ADDRESS; ?></span>
                    </div>
                </div>
                
                <div class="flex space-x-4">
                    <a href="<?php echo FACEBOOK_URL; ?>" class="w-10 h-10 bg-pink-500 rounded-full flex items-center justify-center hover:bg-opacity-80 transition-colors">
                        <span class="text-white font-bold">f</span>
                    </a>
                    <a href="<?php echo TWITTER_URL; ?>" class="w-10 h-10 bg-accent rounded-full flex items-center justify-center hover:bg-opacity-80 transition-colors">
                        <span class="text-white font-bold">t</span>
                    </a>
                    <a href="<?php echo INSTAGRAM_URL; ?>" class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center hover:bg-opacity-80 transition-colors">
                        <span class="text-white font-bold">ig</span>
                    </a>
                </div>
            </div>              <div>
                <h3 class="text-lg font-semibold mb-6"><?php echo $lang['featuresTitle'] ?? 'Features'; ?></h3>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="<?php echo langUrl('/features'); ?>" class="hover:text-white transition-colors"><?php echo $lang['feature1Title'] ?? 'AI Acne Detection'; ?></a></li>
                    <li><a href="<?php echo langUrl('/features'); ?>" class="hover:text-white transition-colors"><?php echo $lang['feature2Title'] ?? 'Treatment Recommendations'; ?></a></li>
                    <li><a href="<?php echo langUrl('/features'); ?>" class="hover:text-white transition-colors"><?php echo $lang['feature3Title'] ?? 'Progress Tracking'; ?></a></li>
                    <li><a href="<?php echo langUrl('/features'); ?>" class="hover:text-white transition-colors"><?php echo $lang['feature4Title'] ?? 'Smart Camera Scan'; ?></a></li>
                </ul>
            </div>
              <div>
                <h3 class="text-lg font-semibold mb-6"><?php echo $lang['companyMenu'] ?? 'Company'; ?></h3>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="<?php echo langUrl('/about'); ?>" class="hover:text-white transition-colors"><?php echo $lang['aboutUs'] ?? 'About Us'; ?></a></li>
                    <li><a href="<?php echo langUrl('/privacy'); ?>" class="hover:text-white transition-colors"><?php echo $lang['privacyPolicy'] ?? 'Privacy Policy'; ?></a></li>
                    <li><a href="<?php echo langUrl('/terms'); ?>" class="hover:text-white transition-colors"><?php echo $lang['termsService'] ?? 'Terms of Service'; ?></a></li>
                    <li><a href="<?php echo langUrl('/contact'); ?>" class="hover:text-white transition-colors"><?php echo $lang['contactMenu'] ?? 'Contact'; ?></a></li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-gray-700 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center">
            <p class="text-gray-400 text-sm">
                © <?php echo date('Y'); ?> <?php echo SITE_AUTHOR; ?>. All rights reserved.
            </p>
            <p class="text-gray-400 text-sm mt-4 sm:mt-0">
                Made with ❤️ for acne diagnosis worldwide
            </p>
        </div>
    </div>
</footer>
