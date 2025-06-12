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
    $title = $lang['siteName'] . ' - ' . $lang['termsTitle'];
    $description = 'Terms of Service for FaceDia - AI Acne Diagnostic Scan. Learn about the terms and conditions for using our application.';
    generateMetaTags($title, $description, 'terms of service, terms and conditions, legal, FaceDia, acne diagnosis'); 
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
    generatePageSchema("WebPage", [
        "name" => $title,
        "description" => $description,
        "url" => langUrl('/terms'),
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
                    ['name' => $lang['termsTitle']]
                ]); 
                ?>
            </div>
            
            <div class="text-center text-white mt-8">
                <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $lang['termsTitle']; ?></h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    <?php echo $lang['termsSubtitle'] ?? 'Terms and conditions for using FaceDia'; ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="py-16">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-pink-500 to-cyan-500 bg-clip-text text-transparent">
                        <?php echo $lang['termsTitle']; ?>
                    </h1>
                    <p class="text-lg text-gray-600">Last updated: January 01, 2025</p>
                </div>

                <!-- Content -->
                <div class="prose prose-lg max-w-none">
                    <p class="text-lg text-gray-700 mb-8">
                        These Terms of Service ("Terms", "Terms of Service") govern your use of our FaceDia application operated by FaceDia Labs.
                    </p>
                    
                    <p class="text-gray-700 mb-8">
                        Your access to and use of the Service is conditioned on your acceptance of and compliance with these Terms. By accessing or using the Service you agree to be bound by these Terms.
                    </p>

                    <div class="space-y-8">
                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="file-text" class="w-6 h-6 mr-3 text-pink-500"></i>
                                Acceptance of Terms
                            </h2>
                            <p class="text-gray-700 mb-4">
                                By downloading, installing, or using the FaceDia application, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our Service.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="smartphone" class="w-6 h-6 mr-3 text-cyan-500"></i>
                                Description of Service
                            </h2>
                            <p class="text-gray-700 mb-4">
                                FaceDia is a mobile application that uses artificial intelligence to analyze facial images and provide information about potential acne and skin conditions. The Service is designed for informational purposes only and should not replace professional medical advice.
                            </p>
                            
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 my-6">
                                <div class="flex">
                                    <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-400 mr-3 mt-0.5"></i>
                                    <div>
                                        <p class="text-sm text-yellow-700">
                                            <strong>Medical Disclaimer:</strong> The information provided by FaceDia is for educational purposes only and is not intended as a substitute for professional medical advice, diagnosis, or treatment.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="user-check" class="w-6 h-6 mr-3 text-accent"></i>
                                User Responsibilities
                            </h2>
                            <p class="text-gray-700 mb-4">When using our Service, you agree to:</p>
                            <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                                <li>Provide accurate information when using the application</li>
                                <li>Use the Service for personal, non-commercial purposes only</li>
                                <li>Not attempt to reverse engineer or modify the application</li>
                                <li>Not use the Service for any illegal or unauthorized purpose</li>
                                <li>Respect the intellectual property rights of the application</li>
                            </ul>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="camera" class="w-6 h-6 mr-3 text-pink-500"></i>
                                Image Usage and Privacy
                            </h2>
                            <p class="text-gray-700 mb-4">
                                When you use FaceDia, you may provide images of your face for analysis. By using our Service, you grant us the right to process these images solely for the purpose of providing acne analysis and improving our AI algorithms.
                            </p>
                            <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                                <li>Images are processed locally on your device when possible</li>
                                <li>Images sent to our servers are encrypted and anonymized</li>
                                <li>We do not share your images with third parties without your explicit consent</li>
                                <li>You can request deletion of your images at any time</li>
                            </ul>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="shield" class="w-6 h-6 mr-3 text-cyan-500"></i>
                                Limitation of Liability
                            </h2>
                            <p class="text-gray-700 mb-4">
                                To the fullest extent permitted by applicable law, FaceDia Labs shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of the Service.
                            </p>
                            <p class="text-gray-700 mb-4">
                                The Service is provided "as is" without warranties of any kind, either express or implied, including but not limited to warranties of merchantability, fitness for a particular purpose, or non-infringement.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="copyright" class="w-6 h-6 mr-3 text-accent"></i>
                                Intellectual Property
                            </h2>
                            <p class="text-gray-700 mb-4">
                                The Service and its original content, features, and functionality are and will remain the exclusive property of FaceDia Labs and its licensors. The Service is protected by copyright, trademark, and other laws.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="x-circle" class="w-6 h-6 mr-3 text-red-500"></i>
                                Termination
                            </h2>
                            <p class="text-gray-700 mb-4">
                                We may terminate or suspend your access immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="edit-3" class="w-6 h-6 mr-3 text-pink-500"></i>
                                Changes to Terms
                            </h2>
                            <p class="text-gray-700 mb-4">
                                We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material, we will try to provide at least 30 days notice prior to any new terms taking effect.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="mail" class="w-6 h-6 mr-3 text-cyan-500"></i>
                                Contact Information
                            </h2>
                            <p class="text-gray-700 mb-4">If you have any questions about these Terms of Service, please contact us:</p>
                            
                            <div class="bg-gray-50 rounded-lg p-6">
                                <ul class="space-y-3">
                                    <li class="flex items-center">
                                        <i data-lucide="user" class="w-5 h-5 mr-3 text-pink-500"></i>
                                        <span>Developer: <?php echo DEVELOPER_NAME; ?></span>
                                    </li>
                                    <li class="flex items-center">
                                        <i data-lucide="mail" class="w-5 h-5 mr-3 text-cyan-500"></i>
                                        <span>Email: <a href="mailto:<?php echo DEVELOPER_EMAIL; ?>" class="text-cyan-500 hover:underline"><?php echo DEVELOPER_EMAIL; ?></a></span>
                                    </li>
                                    <li class="flex items-center">
                                        <i data-lucide="map-pin" class="w-5 h-5 mr-3 text-accent"></i>
                                        <span>Country: <?php echo DEVELOPER_COUNTRY; ?></span>
                                    </li>
                                </ul>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include 'components/footer.php'; ?>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>
