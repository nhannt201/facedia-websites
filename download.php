<?php include_once 'config/config.php'; ?>
<?php include_once 'config/languages.php'; ?>
<?php include_once 'functions/helpers.php'; ?>

<?php
// Set language to English only
$currentLang = 'en';

// Load language content
$lang = $languages[$currentLang];
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <?php 
    $title = $lang['siteName'] . ' - ' . $lang['downloadTitle'];
    $description = $lang['downloadSubtitle'];
    generateMetaTags($title, $description, $lang['siteKeywords']); 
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

    
    <!-- Structured Data -->
    <?php
    generatePageSchema("WebPage", [
        "name" => $title,
        "description" => $description,
        "url" => langUrl('/download'),
        "isPartOf" => [
            "@type" => "WebSite",
            "name" => SITE_NAME,
            "url" => SITE_URL
        ]
    ]);

    // App Schema
    generatePageSchema("MobileApplication", [
        "name" => "FaceDia",
        "applicationCategory" => "Medical",
        "operatingSystem" => "Android",
        "description" => $lang['siteDescription'],
        "url" => SITE_URL,
        "downloadUrl" => GOOGLE_PLAY_URL,
        "offers" => [
            "@type" => "Offer",
            "price" => "0",
            "priceCurrency" => "USD"
        ],
        "aggregateRating" => [
            "@type" => "AggregateRating",
            "ratingValue" => "3.7",
            "ratingCount" => "122"
        ]
    ]);
    ?>
</head>
<body class="font-sans antialiased">
    
    <?php include 'components/navigation.php'; ?>    <!-- Header Section -->
    <section class="pt-20 pb-12 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-white">
                <?php 
                generateBreadcrumb([
                    ['name' => $lang['homeMenu'], 'url' => langUrl('/')],
                    ['name' => $lang['downloadTitle']]
                ]); 
                ?>
            </div>
            
            <div class="text-center text-white mt-8">
                <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $lang['downloadTitle']; ?></h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    <?php echo $lang['downloadSubtitle']; ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Download Section -->
    <section class="py-20 bg-gray-50">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-center">
                <!-- Main Download Button -->
                <div class="bg-white rounded-3xl p-12 shadow-xl mb-12">
                    <div class="w-24 h-24 mx-auto mb-8">
                        <img src="/assets/images/logo.png" alt="FaceDia Logo" class="w-full h-full object-contain">
                    </div>
                    
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">FaceDia</h2>
                    <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
                        <?php echo $lang['siteDescription']; ?>
                    </p>
                    
                    <a href="<?php echo GOOGLE_PLAY_URL; ?>" 
                       class="inline-flex items-center bg-pink-500 text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-opacity-90 transition-colors shadow-lg transform hover:scale-105 duration-300 mb-6">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" class="h-12 mr-4">
                        <?php echo $lang['downloadBtn']; ?>
                    </a>
                    
                    <div class="flex justify-center items-center space-x-8 mt-8 text-sm text-gray-500">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Free Download
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            Secure & Safe
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                            </svg>
                            Android Only
                        </div>
                    </div>
                </div>
                
                <!-- App Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <div class="text-4xl font-bold text-pink-500 mb-2"><?php echo APP_DOWNLOADS; ?></div>
                        <div class="text-gray-600">Total Downloads</div>
                        <p class="text-sm text-gray-500 mt-2">Join thousands of users worldwide</p>
                    </div>
                    
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <div class="text-4xl font-bold text-cyan-500 mb-2"><?php echo APP_RATING; ?></div>
                        <div class="text-gray-600">User Rating</div>
                        <p class="text-sm text-gray-500 mt-2">Based on Google Play reviews</p>
                    </div>
                    
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <div class="text-4xl font-bold text-accent mb-2"><?php echo APP_FEATURES; ?></div>
                        <div class="text-gray-600">AI Features</div>
                        <p class="text-sm text-gray-500 mt-2">Advanced diagnostic tools</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- System Requirements -->
    <section class="py-20 bg-white">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">System Requirements</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-2xl p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <span class="text-2xl mr-3">📱</span>
                        Android Requirements
                    </h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Android 5.0 and up
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Camera permission required
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            50MB free storage
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Internet connection for AI analysis
                        </li>
                    </ul>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <span class="text-2xl mr-3">🍎</span>
                        iOS Version
                    </h3>
                    <div class="text-center py-8">
                        <div class="text-6xl mb-4">⏳</div>
                        <p class="text-gray-600 mb-4">Coming Soon to iOS</p>
                        <p class="text-sm text-gray-500">We're working hard to bring FaceDia to the App Store. Stay tuned!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-gray-50">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Frequently Asked Questions</h2>
            
            <div class="space-y-4">
                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(1)">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold">Is FaceDia free to download?</h3>
                            <svg class="w-5 h-5 transform transition-transform" id="arrow1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="hidden px-6 pb-6" id="answer1">
                        <p class="text-gray-600">Yes, FaceDia is completely free to download and use. There are no hidden fees or subscription costs.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(2)">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold">How accurate is the AI diagnosis?</h3>
                            <svg class="w-5 h-5 transform transition-transform" id="arrow2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="hidden px-6 pb-6" id="answer2">
                        <p class="text-gray-600">Our AI technology provides professional-grade accuracy for acne detection. However, for serious skin conditions, we always recommend consulting with a dermatologist.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(3)">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold">Is my data secure?</h3>
                            <svg class="w-5 h-5 transform transition-transform" id="arrow3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="hidden px-6 pb-6" id="answer3">
                        <p class="text-gray-600">Yes, we take privacy seriously. All images are encrypted and processed securely. We never share your personal data with third parties.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
    
    <!-- Scripts -->
    <script>
        function toggleFAQ(id) {
            const answer = document.getElementById('answer' + id);
            const arrow = document.getElementById('arrow' + id);
            
            if (answer.classList.contains('hidden')) {
                answer.classList.remove('hidden');
                arrow.classList.add('rotate-180');
            } else {
                answer.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        }
    </script>
    
    <script src="/assets/js/app.js"></script>
</body>
</html>
