<!-- Hero Section -->
<section class="relative py-20 lg:py-24 overflow-hidden bg-gradient-to-br from-blue-50 via-white to-purple-50">    <!-- Background Video -->
    <div class="absolute inset-0 opacity-10">
        <iframe 
            width="100%" 
            height="100%" 
            src="https://www.youtube.com/embed/JMj_rcOyDIM?autoplay=1&mute=1&controls=0&modestbranding=1&rel=0&fs=0&loop=1&playlist=JMj_rcOyDIM&showinfo=0&iv_load_policy=3&start=0" 
            title="FaceDia Background"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            class="w-full h-full object-cover filter blur-lg scale-110"
        ></iframe>
    </div>
    
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-white/90 via-white/70 to-white/90"></div>
    
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Text Content - Left Column -->
            <div class="text-center lg:text-left space-y-6">
                <h1 class="text-4xl lg:text-6xl font-bold bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent leading-tight">
                    <?php echo $languages[$currentLang]['heroTitle']; ?>
                </h1>
                <p class="text-lg lg:text-xl text-gray-600 leading-relaxed">
                    <?php echo $languages[$currentLang]['heroSubtitle']; ?>
                </p>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="<?php echo GOOGLE_PLAY_URL; ?>" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full hover:shadow-lg transition-all duration-300 transform hover:scale-105 font-semibold">
                        <i data-lucide="smartphone" class="w-5 h-5 mr-2"></i>
                        <?php echo $languages[$currentLang]['downloadApp']; ?>
                    </a>
                    <button onclick="document.querySelector('.demo-video').scrollIntoView({behavior: 'smooth'})" 
                       class="inline-flex items-center px-6 py-3 border-2 border-blue-600 text-blue-600 rounded-full hover:bg-blue-600 hover:text-white transition-all duration-300 font-semibold">
                        <i data-lucide="play-circle" class="w-5 h-5 mr-2"></i>
                        <?php echo $languages[$currentLang]['watchVideo']; ?>
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 text-center lg:text-left pt-4">
                    <div>
                        <div class="text-2xl lg:text-3xl font-bold text-blue-600"><?php echo APP_DOWNLOADS; ?></div>
                        <div class="text-sm text-gray-600"><?php echo $languages[$currentLang]['downloads']; ?></div>
                    </div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-bold text-purple-600"><?php echo APP_RATING; ?></div>
                        <div class="text-sm text-gray-600"><?php echo $languages[$currentLang]['rating']; ?></div>
                    </div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-bold text-pink-600"><?php echo $languages[$currentLang]['highAccuracy']; ?></div>
                        <div class="text-sm text-gray-600"><?php echo $languages[$currentLang]['accuracy']; ?></div>
                    </div>
                </div>
            </div>

            <!-- Visual Content - Right Column -->
            <div class="relative flex justify-center lg:justify-end">
                <!-- Phone Mockup -->
                <div class="relative transform hover:scale-105 transition-transform duration-300">
                    <div class="relative w-56 h-96 lg:w-64 lg:h-[450px] bg-gray-900 rounded-[2.5rem] p-2 shadow-2xl">
                        <div class="w-full h-full bg-black rounded-[2rem] overflow-hidden relative">
                            <!-- Notch -->
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-28 h-5 bg-gray-900 rounded-b-xl z-10"></div>
                              <!-- Screen Content -->
                            <img src="<?php echo getImageUrl('f55cc19c9605295b701416.jpg'); ?>" 
                                 alt="FaceDia App Screenshot" 
                                 class="w-full h-full object-cover"
                                 onerror="this.src='/assets/images/logo.png'">
                        </div>
                    </div>

                    <!-- Floating Icons -->
                    <div class="absolute -top-3 -right-3 w-16 h-16 bg-white rounded-2xl shadow-lg flex items-center justify-center animate-bounce">
                        <i data-lucide="zap" class="w-8 h-8 text-blue-600"></i>
                    </div>
                    <div class="absolute -bottom-3 -left-3 w-14 h-14 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl shadow-lg flex items-center justify-center animate-pulse">
                        <i data-lucide="camera" class="w-7 h-7 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Demo Video Section -->
<section class="py-16 bg-gray-50 demo-video">
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl lg:text-4xl font-bold mb-8 text-gray-800">
                Watch App Demo
            </h2>
            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">                    <iframe 
                        width="100%" 
                        height="100%" 
                        src="https://www.youtube.com/embed/JMj_rcOyDIM?autoplay=1&mute=1&controls=1&modestbranding=1&rel=0&fs=1&loop=1&playlist=JMj_rcOyDIM" 
                        title="FaceDia Demo - English"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen
                        class="w-full h-full"
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
