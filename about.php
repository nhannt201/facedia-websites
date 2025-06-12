<?php include_once 'config/config.php'; ?>
<?php include_once 'config/languages.php'; ?>
<?php include_once 'functions/helpers.php'; ?>

<?php
// Set language to English only
$currentLang = 'en';
$lang = $languages[$currentLang];
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <?php 
    $title = $lang['siteName'] . ' - ' . $lang['aboutTitle'];
    $description = 'About FaceDia Labs and our mission to revolutionize acne diagnosis using AI technology. Meet our team and learn about our innovative approach.';
    generateMetaTags($title, $description, 'about us, FaceDia Labs, AI technology, acne diagnosis, team, mission'); 
    ?>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/images/logo.png">
    
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF6B9D',
                        secondary: '#4ECDC4',
                        accent: '#45B7D1',
                        dark: '#2C3E50',
                        light: '#F8F9FA'
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Structured Data -->
    <?php
    generatePageSchema("AboutPage", [
        "name" => $title,
        "description" => $description,
        "url" => langUrl('/about'),
        "isPartOf" => [
            "@type" => "WebSite",
            "name" => SITE_NAME,
            "url" => SITE_URL
        ]
    ]);
    ?>
</head>
<body class="bg-gray-50 text-gray-900">
    
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>    <!-- Header Section -->
    <section class="pt-20 pb-12 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-white">
                <?php 
                breadcrumb([
                    ['name' => $lang['homeMenu'], 'url' => langUrl('/')],
                    ['name' => $lang['aboutTitle']]
                ]); 
                ?>
            </div>
            
            <div class="text-center text-white mt-8">
                <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $lang['aboutTitle']; ?></h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    <?php echo $lang['aboutSubtitle'] ?? 'Learn more about FaceDia and our mission'; ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Hero Section -->    <section class="py-20 bg-gradient-to-br from-pink-50 via-secondary/10 to-blue-50">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    <span class="bg-gradient-to-r from-pink-500 to-cyan-500 bg-clip-text text-transparent">
                        <?php echo $lang['aboutTitle']; ?>
                    </span>
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                    <?php echo $lang['aboutDesc']; ?>
                </p>
                  <!-- Video Section -->
                <div class="max-w-4xl mx-auto mt-12">
                    <!-- English Video -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-4 flex items-center justify-center">
                                <i data-lucide="play-circle" class="w-6 h-6 mr-2 text-pink-500"></i>
                                App Demo Video
                            </h3>
                            <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">                                <iframe 
                                    width="100%" 
                                    height="100%" 
                                    src="https://www.youtube.com/embed/JMj_rcOyDIM?autoplay=1&mute=1&controls=1&modestbranding=1&rel=0&fs=1&loop=1&playlist=JMj_rcOyDIM" 
                                    title="FaceDia Demo"
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen
                                    class="w-full h-full"
                                ></iframe>
                            </div>
                            <div class="text-center mt-4">
                                <a href="<?php echo VIDEO_EN_URL; ?>" target="_blank" class="inline-flex items-center text-pink-500 hover:text-pink-500/80 transition-colors">
                                    <i data-lucide="external-link" class="w-4 h-4 mr-2"></i>
                                    <?php echo $lang['watchVideo']; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-20">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 flex items-center">
                        <i data-lucide="target" class="w-8 h-8 mr-3 text-pink-500"></i>
                        Our Mission
                    </h2>
                    <p class="text-lg text-gray-600 mb-6">
                        At FaceDia Labs, we're on a mission to democratize access to dermatological expertise through cutting-edge AI technology. We believe everyone deserves accurate, accessible, and affordable skin health analysis.
                    </p>
                    <p class="text-gray-600 mb-6">
                        Our advanced artificial intelligence algorithms have been trained on thousands of dermatological cases to provide you with professional-grade acne analysis right from your smartphone.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-4 bg-pink-50 rounded-lg">
                            <div class="text-2xl font-bold text-pink-500"><?php echo APP_DOWNLOADS; ?></div>
                            <div class="text-sm text-gray-600">Downloads</div>
                        </div>
                        <div class="text-center p-4 bg-secondary/10 rounded-lg">
                            <div class="text-2xl font-bold text-cyan-500"><?php echo APP_RATING; ?></div>
                            <div class="text-sm text-gray-600">Rating</div>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="bg-white rounded-xl p-6 shadow-lg">
                            <i data-lucide="brain" class="w-8 h-8 text-pink-500 mb-3"></i>
                            <h3 class="font-semibold mb-2">AI-Powered</h3>
                            <p class="text-sm text-gray-600">Advanced machine learning algorithms</p>
                        </div>
                        <div class="bg-white rounded-xl p-6 shadow-lg">
                            <i data-lucide="shield-check" class="w-8 h-8 text-cyan-500 mb-3"></i>
                            <h3 class="font-semibold mb-2">Privacy First</h3>
                            <p class="text-sm text-gray-600">Your data is encrypted and protected</p>
                        </div>
                    </div>
                    <div class="space-y-4 mt-8">
                        <div class="bg-white rounded-xl p-6 shadow-lg">
                            <i data-lucide="smartphone" class="w-8 h-8 text-accent mb-3"></i>
                            <h3 class="font-semibold mb-2">Mobile First</h3>
                            <p class="text-sm text-gray-600">Designed for modern smartphones</p>
                        </div>
                        <div class="bg-white rounded-xl p-6 shadow-lg">
                            <i data-lucide="heart" class="w-8 h-8 text-pink-500 mb-3"></i>
                            <h3 class="font-semibold mb-2">User Focused</h3>
                            <p class="text-sm text-gray-600">Built with user experience in mind</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Developer Section -->
    <section class="py-20 bg-gray-50">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-pink-500 to-cyan-500 bg-clip-text text-transparent">
                        <?php echo $lang['developerInfo']; ?>
                    </span>
                </h2>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12">
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gradient-to-r from-pink-500 to-cyan-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="user" class="w-12 h-12 text-white"></i>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-gray-900 mb-2"><?php echo DEVELOPER_NAME; ?></h3>
                        <p class="text-gray-600 mb-6">Lead Developer & Founder</p>
                        
                        <div class="grid md:grid-cols-3 gap-6 text-center">
                            <div class="p-4">
                                <i data-lucide="mail" class="w-6 h-6 text-pink-500 mx-auto mb-2"></i>
                                <div class="text-sm text-gray-600">Email</div>
                                <a href="mailto:<?php echo DEVELOPER_EMAIL; ?>" class="text-pink-500 hover:underline">
                                    <?php echo DEVELOPER_EMAIL; ?>
                                </a>
                            </div>
                            
                            <div class="p-4">
                                <i data-lucide="map-pin" class="w-6 h-6 text-cyan-500 mx-auto mb-2"></i>
                                <div class="text-sm text-gray-600">Location</div>
                                <div class="font-medium"><?php echo DEVELOPER_COUNTRY; ?></div>
                            </div>
                            
                            <div class="p-4">
                                <i data-lucide="globe" class="w-6 h-6 text-accent mx-auto mb-2"></i>
                                <div class="text-sm text-gray-600">Website</div>
                                <a href="<?php echo SITE_URL; ?>" class="text-accent hover:underline">
                                    <?php echo SITE_URL; ?>
                                </a>
                            </div>
                        </div>
                        
                        <div class="mt-8 p-6 bg-gray-50 rounded-xl">
                            <p class="text-gray-700 italic">
                                "Our goal is to make professional dermatological analysis accessible to everyone, anywhere in the world, through the power of artificial intelligence."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Section -->
    <section class="py-20">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Technology Behind FaceDia</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Learn about the advanced AI technology that powers our acne diagnostic system
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="cpu" class="w-8 h-8 text-pink-500"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Machine Learning</h3>
                    <p class="text-gray-600">
                        Our deep learning models are trained on thousands of dermatological images to provide accurate acne classification and severity assessment.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="eye" class="w-8 h-8 text-cyan-500"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Computer Vision</h3>
                    <p class="text-gray-600">
                        Advanced image processing algorithms analyze facial features and skin conditions with professional-grade precision.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="trending-up" class="w-8 h-8 text-accent"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Continuous Learning</h3>
                    <p class="text-gray-600">
                        Our AI models continuously improve through anonymized data analysis, ensuring better accuracy over time.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-pink-500 to-cyan-500">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Ready to Experience the Future of Skin Analysis?
            </h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Join thousands of users worldwide who trust FaceDia for accurate, AI-powered acne diagnosis.
            </p>
            <div class="space-y-4 sm:space-y-0 sm:space-x-4 sm:flex sm:justify-center">
                <a href="<?php echo GOOGLE_PLAY_URL; ?>" target="_blank" 
                   class="inline-flex items-center px-8 py-4 bg-white text-pink-500 rounded-xl font-semibold hover:bg-gray-100 transition-colors">
                    <i data-lucide="download" class="w-5 h-5 mr-2"></i>
                    <?php echo $lang['downloadBtn']; ?>
                </a>
                <a href="<?php echo langUrl('/contact'); ?>" 
                   class="inline-flex items-center px-8 py-4 border-2 border-white text-white rounded-xl font-semibold hover:bg-white hover:text-pink-500 transition-colors">
                    <i data-lucide="mail" class="w-5 h-5 mr-2"></i>
                    <?php echo $lang['contactMenu']; ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'components/footer.php'; ?>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>
