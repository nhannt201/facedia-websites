<!-- How It Works -->
<section class="section-padding bg-white">
    <div class="container-custom">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
                <?php echo $lang['howItWorksTitle']; ?>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo $lang['howItWorksSubtitle']; ?>
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-12">
            <!-- Step 1 -->
            <div class="text-center group">
                <div class="relative mb-8">
                    <div class="w-32 h-32 bg-gradient-to-r from-primary to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform shadow-2xl">
                        <i data-lucide="camera" class="w-16 h-16 text-white"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-sm">1</div>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['step1Title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $lang['step1Description']; ?></p>
                <?php if (file_exists("assets/images/en/4dac9f48c8d1778f2ec011.jpg")): ?>
                <img src="/assets/images/en/4dac9f48c8d1778f2ec011.jpg" 
                     alt="Take Photo" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
            
            <!-- Step 2 -->
            <div class="text-center group">
                <div class="relative mb-8">
                    <div class="w-32 h-32 bg-gradient-to-r from-accent to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform shadow-2xl">
                        <i data-lucide="brain" class="w-16 h-16 text-white"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-sm">2</div>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['step2Title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $lang['step2Description']; ?></p>
                <?php if (file_exists("assets/images/en/b8173b256fbcd0e289ad18.jpg")): ?>
                <img src="/assets/images/en/b8173b256fbcd0e289ad18.jpg" 
                     alt="AI Analysis" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
            
            <!-- Step 3 -->
            <div class="text-center group">
                <div class="relative mb-8">
                    <div class="w-32 h-32 bg-gradient-to-r from-secondary to-teal-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform shadow-2xl">
                        <i data-lucide="heart-pulse" class="w-16 h-16 text-white"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white font-bold text-sm">3</div>
                </div>                <h3 class="text-2xl font-bold mb-4 text-gray-800"><?php echo $lang['step3Title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $lang['step3Description']; ?></p>
                <?php if (file_exists("assets/images/en/182915c2425bfd05a44a14.jpg")): ?>
                <img src="/assets/images/en/182915c2425bfd05a44a14.jpg" 
                     alt="Get Results" 
                     class="w-full h-48 object-cover rounded-lg shadow-md">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
