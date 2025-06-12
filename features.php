<?php include_once 'config/config.php'; ?>
<?php include_once 'config/languages.php'; ?>
<?php include_once 'functions/helpers.php'; ?>

<?php
// Set language to English only
$currentLang = 'en';
$lang = $languages[$currentLang];
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <?php 
    $title = $lang['siteName'] . ' - ' . $lang['featuresTitle'];
    $description = $lang['featuresSubtitle'];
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
        "url" => langUrl('/features'),
        "isPartOf" => [
            "@type" => "WebSite",
            "name" => SITE_NAME,
            "url" => SITE_URL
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
                    ['name' => $lang['featuresTitle']]
                ]); 
                ?>
            </div>
            
            <div class="text-center text-white mt-8">
                <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $lang['featuresTitle']; ?></h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    <?php echo $lang['featuresSubtitle']; ?>
                </p>
            </div>
        </div>
    </section><!-- Features Section -->
    <section class="py-20 bg-gray-50">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-purple-500 rounded-2xl flex items-center justify-center mb-6">
                        <span class="text-2xl">🤖</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4"><?php echo $lang['feature1Title']; ?></h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo $lang['feature1Desc']; ?>
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mb-6">
                        <span class="text-2xl">💊</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4"><?php echo $lang['feature2Title']; ?></h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo $lang['feature2Desc']; ?>
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-500 rounded-2xl flex items-center justify-center mb-6">
                        <span class="text-2xl">📊</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4"><?php echo $lang['feature3Title']; ?></h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo $lang['feature3Desc']; ?>
                    </p>
                </div>
                
                <!-- Feature 4 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center mb-6">
                        <span class="text-2xl">📸</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4"><?php echo $lang['feature4Title']; ?></h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo $lang['feature4Desc']; ?>
                    </p>
                </div>
                
                <!-- Feature 5 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mb-6">
                        <span class="text-2xl">🤖</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4"><?php echo $lang['feature5Title']; ?></h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo $lang['feature5Desc']; ?>
                    </p>
                </div>
                
                <!-- Feature 6 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-2xl flex items-center justify-center mb-6">
                        <span class="text-2xl">🔒</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4"><?php echo $lang['feature6Title']; ?></h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo $lang['feature6Desc']; ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Download CTA -->
    <section class="py-20 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none text-center">
            <h2 class="text-4xl font-bold text-white mb-6"><?php echo $lang['downloadTitle']; ?></h2>
            <p class="text-xl text-gray-200 mb-10 max-w-2xl mx-auto">
                <?php echo $lang['downloadSubtitle']; ?>
            </p>
            
            <a href="<?php echo GOOGLE_PLAY_URL; ?>" 
               class="bg-white text-gray-900 px-10 py-5 rounded-2xl font-bold text-lg hover:bg-gray-100 transition-colors shadow-xl transform hover:scale-105 duration-300 inline-block">
                <?php echo $lang['downloadBtn']; ?>
            </a>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
    
    <script src="/assets/js/app.js"></script>
</body>
</html>
