<!-- Features Section -->
<section id="features" class="py-20 bg-white">
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 bg-gradient-to-r from-pink-500 to-blue-500 bg-clip-text text-transparent">
                <?php echo $lang['featuresTitle']; ?>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo $lang['featuresSubtitle']; ?>
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1: AI Diagnosis -->
            <div class="group bg-gradient-to-br from-pink-50 to-pink-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-pink-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="brain" class="w-8 h-8 text-white"></i>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['feature1Title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $lang['feature1Description']; ?></p>
                <?php if (file_exists("assets/images/en/image.png")): ?>
                <img src="/assets/images/en/image.png" 
                     alt="AI Diagnosis" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
            
            <!-- Feature 2: Easy Photo Capture -->
            <div class="group bg-gradient-to-br from-blue-500/5 to-blue-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="camera" class="w-8 h-8 text-white"></i>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['feature2Title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $lang['feature2Description']; ?></p>
                <?php if (file_exists("assets/images/en/image2.png")): ?>
                <img src="/assets/images/en/image2.png" 
                     alt="Photo Capture" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
            
            <!-- Feature 3: Instant Results -->
            <div class="group bg-gradient-to-br from-cyan-500/5 to-teal-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-gradient-to-r from-cyan-500 to-teal-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="zap" class="w-8 h-8 text-white"></i>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['feature3Title']; ?></h3>                <p class="text-gray-600 mb-6"><?php echo $lang['feature3Description']; ?></p>
                <?php if (file_exists("assets/images/en/image3.png")): ?>
                <img src="/assets/images/en/image3.png" 
                     alt="Instant Results" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
            
            <!-- Feature 4: Treatment Recommendations -->
            <div class="group bg-gradient-to-br from-green-50 to-emerald-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="heart-pulse" class="w-8 h-8 text-white"></i>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['feature4Title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $lang['feature4Description']; ?></p>
                <?php if (file_exists("assets/images/en/bc752c997b00c45e9d1113.jpg")): ?>
                <img src="/assets/images/en/bc752c997b00c45e9d1113.jpg" 
                     alt="Treatment Recommendations" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
            
            <!-- Feature 5: Progress Tracking -->
            <div class="group bg-gradient-to-br from-purple-50 to-violet-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-violet-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="trending-up" class="w-8 h-8 text-white"></i>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['feature5Title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $lang['feature5Description']; ?></p>
                <?php if (file_exists("assets/images/en/bd16fbc3ac5a13044a4b15.jpg")): ?>
                <img src="/assets/images/en/bd16fbc3ac5a13044a4b15.jpg" 
                     alt="Progress Tracking" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
            
            <!-- Feature 6: Multi-language Support -->
            <div class="group bg-gradient-to-br from-orange-50 to-red-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="globe" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['feature6Title']; ?></h3>                <p class="text-gray-600 mb-6"><?php echo $lang['feature6Description']; ?></p>
                <?php if (file_exists("assets/images/en/f55cc19c9605295b701416.jpg")): ?>
                <img src="/assets/images/en/f55cc19c9605295b701416.jpg" 
                     alt="Multi-language Support" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
