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
    $title = $lang['siteName'] . ' - ' . $lang['privacyTitle'];
    $description = 'Privacy Policy for FaceDia - AI Acne Diagnostic Scan. Learn how we protect and handle your personal data and privacy.';
    generateMetaTags($title, $description, 'privacy policy, data protection, GDPR, FaceDia, acne diagnosis'); 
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
        "url" => langUrl('/privacy'),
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
                    ['name' => $lang['privacyTitle']]
                ]); 
                ?>
            </div>
            
            <div class="text-center text-white mt-8">
                <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $lang['privacyTitle']; ?></h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    <?php echo $lang['privacySubtitle'] ?? 'Your privacy is important to us'; ?>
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
                        <?php echo $lang['privacyTitle']; ?>
                    </h1>
                    <p class="text-lg text-gray-600">Last updated: January 01, 2025</p>
                </div>

                <!-- Content -->
                <div class="prose prose-lg max-w-none">
                    <p class="text-lg text-gray-700 mb-8">
                        This Privacy Policy describes Our policies and procedures on the collection, use and disclosure of Your information when You use the Service and tells You about Your privacy rights and how the law protects You.
                    </p>
                    
                    <p class="text-gray-700 mb-8">
                        We use Your Personal data to provide and improve the Service. By using the Service, You agree to the collection and use of information in accordance with this Privacy Policy.
                    </p>

                    <div class="space-y-8">
                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="info" class="w-6 h-6 mr-3 text-pink-500"></i>
                                Interpretation and Definitions
                            </h2>
                            
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Interpretation</h3>
                            <p class="text-gray-700 mb-4">
                                The words of which the initial letter is capitalized have meanings defined under the following conditions. The following definitions shall have the same meaning regardless of whether they appear in singular or in plural.
                            </p>
                            
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Definitions</h3>
                            <p class="text-gray-700 mb-4">For the purposes of this Privacy Policy:</p>
                            
                            <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                                <li><strong>Application</strong> refers to FaceDia - Acne diagnostic scan, the software program provided by the Company.</li>
                                <li><strong>Company</strong> (referred to as either "the Company", "We", "Us" or "Our" in this Agreement) refers to FaceDia Labs.</li>
                                <li><strong>Country</strong> refers to: Vietnam</li>
                                <li><strong>Device</strong> means any device that can access the Service such as a computer, a cellphone or a digital tablet.</li>
                                <li><strong>Personal Data</strong> is any information that relates to an identified or identifiable individual.</li>
                                <li><strong>Service</strong> refers to the Application.</li>
                                <li><strong>You</strong> means the individual accessing or using the Service.</li>
                            </ul>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="database" class="w-6 h-6 mr-3 text-cyan-500"></i>
                                Collecting and Using Your Personal Data
                            </h2>
                            
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Types of Data Collected</h3>
                            
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Personal Data</h4>
                            <p class="text-gray-700 mb-4">
                                While using Our Service, We may ask You to provide Us with certain personally identifiable information that can be used to contact or identify You. This may include:
                            </p>
                            <ul class="list-disc list-inside space-y-1 text-gray-700 ml-4 mb-4">
                                <li>Usage Data</li>
                                <li>Pictures from your Device's camera and photo library (with your permission)</li>
                            </ul>
                            
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Usage Data</h4>
                            <p class="text-gray-700 mb-4">
                                Usage Data is collected automatically when using the Service. This may include information such as Your Device's Internet Protocol address, browser type, browser version, the pages of our Service that You visit, and other diagnostic data.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="shield-check" class="w-6 h-6 mr-3 text-accent"></i>
                                Use of Your Personal Data
                            </h2>
                            
                            <p class="text-gray-700 mb-4">The Company may use Personal Data for the following purposes:</p>
                            <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                                <li><strong>To provide and maintain our Service</strong>, including to monitor the usage of our Service.</li>
                                <li><strong>To manage Your Account</strong>: to manage Your registration as a user of the Service.</li>
                                <li><strong>To contact You</strong>: regarding updates or informative communications related to the functionalities.</li>
                                <li><strong>To provide You</strong> with news, special offers and general information about our services.</li>
                                <li><strong>To manage Your requests</strong>: To attend and manage Your requests to Us.</li>
                                <li><strong>For other purposes</strong>: such as data analysis, identifying usage trends, and improving our Service.</li>
                            </ul>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="lock" class="w-6 h-6 mr-3 text-pink-500"></i>
                                Data Security
                            </h2>
                            
                            <p class="text-gray-700 mb-4">
                                The security of Your Personal Data is important to Us, but remember that no method of transmission over the Internet, or method of electronic storage is 100% secure. While We strive to use commercially acceptable means to protect Your Personal Data, We cannot guarantee its absolute security.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="baby" class="w-6 h-6 mr-3 text-cyan-500"></i>
                                Children's Privacy
                            </h2>
                            
                            <p class="text-gray-700 mb-4">
                                Our Service does not address anyone under the age of 13. We do not knowingly collect personally identifiable information from anyone under the age of 13. If You are a parent or guardian and You are aware that Your child has provided Us with Personal Data, please contact Us.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="refresh-cw" class="w-6 h-6 mr-3 text-accent"></i>
                                Changes to this Privacy Policy
                            </h2>
                            
                            <p class="text-gray-700 mb-4">
                                We may update Our Privacy Policy from time to time. We will notify You of any changes by posting the new Privacy Policy on this page and updating the "Last updated" date at the top of this Privacy Policy.
                            </p>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <i data-lucide="mail" class="w-6 h-6 mr-3 text-pink-500"></i>
                                Contact Us
                            </h2>
                            
                            <p class="text-gray-700 mb-4">If you have any questions about this Privacy Policy, You can contact us:</p>
                            
                            <div class="bg-gray-50 rounded-lg p-6">
                                <ul class="space-y-3">
                                    <li class="flex items-center">
                                        <i data-lucide="mail" class="w-5 h-5 mr-3 text-pink-500"></i>
                                        <span>By email: <a href="mailto:<?php echo DEVELOPER_EMAIL; ?>" class="text-pink-500 hover:underline"><?php echo DEVELOPER_EMAIL; ?></a></span>
                                    </li>
                                    <li class="flex items-center">
                                        <i data-lucide="globe" class="w-5 h-5 mr-3 text-cyan-500"></i>
                                        <span>By visiting: <a href="<?php echo SITE_URL; ?>" class="text-cyan-500 hover:underline"><?php echo SITE_URL; ?></a></span>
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
