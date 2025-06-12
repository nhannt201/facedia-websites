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
    $title = $lang['siteName'] . ' - ' . $lang['screenshotsTitle'];
    $description = $lang['screenshotsSubtitle'];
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

      <!-- Lightbox CSS -->
    <style>
        .lightbox {
            display: none;
            position: fixed;
            z-index: 999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            overflow-y: auto;
        }
        .lightbox-content {
            position: relative;
            margin: 2rem auto;
            max-width: 90vw;
            max-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 4rem);
        }
        .lightbox img {
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 90vh;
            object-fit: contain;
            border-radius: 8px;
        }
        .close {
            position: fixed;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            z-index: 1000;
            transition: color 0.3s ease;
        }
        .close:hover {
            color: #ff6b9d;
        }
    </style>
    
    <!-- Structured Data -->
    <?php
    generatePageSchema("WebPage", [
        "name" => $title,
        "description" => $description,
        "url" => langUrl('/screenshots'),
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
                breadcrumb([
                    ['name' => $lang['homeMenu'], 'url' => langUrl('/')],
                    ['name' => $lang['screenshotsTitle']]
                ]); 
                ?>
            </div>
            
            <div class="text-center text-white mt-8">
                <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $lang['screenshotsTitle']; ?></h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    <?php echo $lang['screenshotsSubtitle']; ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Screenshots Gallery -->
    <section class="py-20 bg-gray-50">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php
                $screenshots = getScreenshots();
                foreach($screenshots as $index => $screenshot):
                ?>
                <div class="relative group cursor-pointer" onclick="openLightbox('<?php echo getImageUrl($screenshot); ?>')">
                    <div class="aspect-[9/16] bg-gray-200 rounded-2xl overflow-hidden shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                        <img src="<?php echo getImageUrl($screenshot); ?>" 
                             alt="<?php echo e($lang['siteName'] . ' Screenshot ' . ($index + 1)); ?>" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                             onerror="this.src='/assets/images/logo.png'">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl flex items-end">
                        <p class="text-white p-4 font-medium">Screenshot <?php echo $index + 1; ?></p>
                    </div>
                    <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm rounded-full p-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                        </svg>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- App Info Section -->
    <section class="py-20 bg-white">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8">App Information</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="text-center">
                    <div class="text-4xl font-bold text-pink-500 mb-2"><?php echo APP_DOWNLOADS; ?></div>
                    <div class="text-gray-600">Total Downloads</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-cyan-500 mb-2"><?php echo APP_RATING; ?></div>
                    <div class="text-gray-600">User Rating</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-accent mb-2"><?php echo APP_FEATURES; ?></div>
                    <div class="text-gray-600">AI Features</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Download CTA -->
    <section class="py-20 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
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

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="close">&times;</span>
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="Screenshot">
        </div>
    </div>

    <?php include 'components/footer.php'; ?>
    
    <!-- Scripts -->
    <script>
        function openLightbox(src) {
            document.getElementById('lightbox').style.display = 'block';
            document.getElementById('lightbox-img').src = src;
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close lightbox on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>
    
    <script src="/assets/js/app.js"></script>
</body>
</html>
