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
    <title>Page Not Found - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="The page you are looking for could not be found. Return to FaceDia homepage to explore our AI acne diagnosis features.">
    <meta name="robots" content="noindex, nofollow">
    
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

</head>
<body class="font-sans antialiased bg-gray-50">
      <?php include 'components/navigation.php'; ?>
    
    <!-- Header Section -->
    <section class="pt-20 pb-12 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">404 - Page Not Found</h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    Oops! The page you're looking for doesn't exist.
                </p>
            </div>
        </div>
    </section>
      <!-- 404 Error Section -->
    <section class="py-20">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-center">
            <!-- 404 Illustration -->
            <div class="mb-8">
                <div class="text-9xl font-bold text-pink-500 mb-4">404</div>
                <div class="text-6xl mb-8">🔍</div>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Page Not Found</h1>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Oops! The page you are looking for doesn't exist. It might have been moved, deleted, or you entered the wrong URL.
            </p>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
                <a href="<?php echo langUrl('/'); ?>" 
                   class="bg-pink-500 text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-opacity-90 transition-colors shadow-lg transform hover:scale-105 duration-300">
                    🏠 Go to Homepage
                </a>
                <a href="<?php echo langUrl('/contact'); ?>" 
                   class="border-2 border-pink-500 text-pink-500 px-8 py-4 rounded-full font-semibold text-lg hover:bg-pink-500 hover:text-white transition-colors transform hover:scale-105 duration-300">
                    📞 Contact Support
                </a>
            </div>
            
            <!-- Quick Links -->
            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Quick Links</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <a href="<?php echo langUrl('/features'); ?>" 
                       class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="text-2xl mb-2">⚡</div>
                        <div class="font-semibold">Features</div>
                    </a>
                    <a href="<?php echo langUrl('/screenshots'); ?>" 
                       class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="text-2xl mb-2">📱</div>
                        <div class="font-semibold">Screenshots</div>
                    </a>
                    <a href="<?php echo langUrl('/download'); ?>" 
                       class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="text-2xl mb-2">📥</div>
                        <div class="font-semibold">Download</div>
                    </a>
                    <a href="<?php echo langUrl('/contact'); ?>" 
                       class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="text-2xl mb-2">📞</div>
                        <div class="font-semibold">Contact</div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
    
    <script src="/assets/js/app.js"></script>
</body>
</html>
