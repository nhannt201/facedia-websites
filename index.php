<?php 
include_once 'config/config.php'; 
include_once 'config/languages.php'; 
include_once 'functions/helpers.php'; 

// Set language to English only
$currentLang = 'en';
$lang = $languages[$currentLang];
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <!-- Preload critical resources -->
    <link rel="preload" href="/assets/images/logo.png" as="image">
    <link rel="preload" href="/assets/images/en/Screenshot_1739807063.png" as="image">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" as="style">
    
    <!-- SEO Meta Tags -->
    <?php 
    $title = $lang['siteName'];
    $description = $lang['siteDescription'];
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
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Structured Data -->
    <?php
    generateAppSchema("MobileApplication", [
        "name" => "FaceDia",
        "applicationCategory" => "MedicalApplication",
        "operatingSystem" => "Android",
        "description" => $lang['siteDescription'],
        "url" => SITE_URL,
        "downloadUrl" => GOOGLE_PLAY_URL,
        "screenshot" => [
            SITE_URL . "/assets/images/" . $currentLang . "/Screenshot_1739807063.png",
            SITE_URL . "/assets/images/" . $currentLang . "/Screenshot_1739807087.png"
        ],
        "offers" => [
            "@type" => "Offer",
            "price" => "0",
            "priceCurrency" => "USD"
        ],
        "aggregateRating" => [
            "@type" => "AggregateRating",
            "ratingValue" => "3.7",
            "ratingCount" => "1000"
        ],
        "author" => [
            "@type" => "Organization",
            "name" => SITE_AUTHOR
        ]
    ]);
    ?>
</head>
<body class="font-inter bg-gradient-to-br from-blue-50 via-white to-pink-50 text-gray-900">
    
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>

    <!-- Hero Section -->
    <?php include 'components/hero-section.php'; ?>

    <!-- Features Section -->
    <?php include 'components/features-section.php'; ?>

    <!-- Screenshots Gallery -->
    <?php include 'components/screenshots-section.php'; ?>

    <!-- How It Works -->
    <?php include 'components/how-it-works-section.php'; ?>

    <!-- FAQ Section -->
    <?php include 'components/faq-section.php'; ?>

    <!-- Download CTA -->
    <?php include 'components/download-cta-section.php'; ?>

    <!-- Footer -->
    <?php include 'components/footer.php'; ?>

    <!-- Lightbox and Scripts -->
    <?php include 'components/scripts-and-styles.php'; ?>

</body>
</html>
