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
    $title = $lang['siteName'] . ' - ' . $lang['contactTitle'];
    $description = 'Contact FaceDia Labs for support, feedback, or business inquiries. We are here to help with your acne diagnosis and skincare questions.';
    generateMetaTags($title, $description, 'contact, support, feedback, FaceDia, acne diagnosis'); 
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
        "url" => langUrl('/contact'),
        "isPartOf" => [
            "@type" => "WebSite",
            "name" => SITE_NAME,
            "url" => SITE_URL
        ]
    ]);

    generatePageSchema("ContactPage", [
        "name" => $title,
        "description" => $description,
        "url" => langUrl('/contact')
    ]);
    ?>
</head>
<body class="font-sans antialiased">
    
    <?php include 'components/navigation.php'; ?>
      <!-- Header Section -->
    <section class="pt-20 pb-12 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600">        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="text-white">
                <?php 
                generateBreadcrumb([
                    ['name' => $lang['homeMenu'], 'url' => langUrl('/')],
                    ['name' => $lang['contactTitle']]
                ]); 
                ?>
            </div>
              
            <div class="text-center text-white mt-8">
                <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $lang['contactTitle']; ?></h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                    <?php echo $lang['contactSubtitle'] ?? 'Get in touch with us for support, feedback, or business inquiries. We\'re here to help!'; ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-gray-50">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">                <!-- Contact Form -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6"><?php echo $lang['contactForm'] ?? 'Send us a message'; ?></h2>
                    
                    <form id="contact-form" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2"><?php echo $lang['nameLabel'] ?? 'Full Name'; ?> *</label>
                            <input type="text" id="name" name="name" required 
                                   placeholder="<?php echo $lang['namePlaceholder'] ?? 'Enter your full name'; ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2"><?php echo $lang['emailLabel'] ?? 'Email Address'; ?> *</label>
                            <input type="email" id="email" name="email" required 
                                   placeholder="<?php echo $lang['emailPlaceholder'] ?? 'Enter your email address'; ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2"><?php echo $lang['subjectLabel'] ?? 'Subject'; ?> *</label>
                            <select id="subject" name="subject" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                <option value=""><?php echo $lang['subjectPlaceholder'] ?? 'Select a subject'; ?></option>
                                <option value="support">Technical Support</option>
                                <option value="feedback">App Feedback</option>
                                <option value="business">Business Inquiry</option>
                                <option value="bug">Bug Report</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2"><?php echo $lang['messageLabel'] ?? 'Message'; ?> *</label>
                            <textarea id="message" name="message" rows="5" required 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                      placeholder="<?php echo $lang['messagePlaceholder'] ?? 'Tell us how we can help you...'; ?>"></textarea>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-pink-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-opacity-90 transition-colors">
                            <?php echo $lang['submitBtn'] ?? 'Send Message'; ?>
                        </button>
                    </form>
                    
                    <div id="form-message" class="mt-4 hidden"></div>
                </div>
                
                <!-- Contact Info -->
                <div class="space-y-8">                    <!-- Support Cards -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo $lang['supportContact'] ?? 'Contact Support'; ?></h3>
                                <p class="text-gray-600"><?php echo $lang['supportDesc'] ?? 'Need help with the app or have questions? We\'re here to assist!'; ?></p>
                            </div>
                        </div>
                        <a href="mailto:contact@facedia.com" class="text-pink-500 hover:underline">contact@facedia.com</a>
                    </div>
                    
                    <!-- Company Info -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-secondary rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>                            <div>
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo $lang['companyMenu'] ?? 'Company'; ?></h3>
                                <p class="text-gray-600"><?php echo DEVELOPER_ADDRESS; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="<?php echo FACEBOOK_URL; ?>" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-opacity-80 transition-colors">
                                <span class="font-bold">f</span>
                            </a>
                            <a href="<?php echo TWITTER_URL; ?>" class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-opacity-80 transition-colors">
                                <span class="font-bold">t</span>
                            </a>
                            <a href="<?php echo INSTAGRAM_URL; ?>" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center text-white hover:bg-opacity-80 transition-colors">
                                <span class="font-bold">ig</span>
                            </a>
                            <a href="<?php echo GOOGLE_PLAY_URL; ?>" class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white hover:bg-opacity-80 transition-colors">
                                <span class="font-bold">GP</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Frequently Asked Questions</h2>
            
            <div class="space-y-4">
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(1)">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold">How do I report a bug or technical issue?</h3>
                            <svg class="w-5 h-5 transform transition-transform" id="arrow1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="hidden px-6 pb-6" id="answer1">
                        <p class="text-gray-600">You can report bugs by using our contact form above and selecting "Bug Report" as the subject. Please include details about your device, Android version, and steps to reproduce the issue.</p>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(2)">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold">How quickly do you respond to inquiries?</h3>
                            <svg class="w-5 h-5 transform transition-transform" id="arrow2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="hidden px-6 pb-6" id="answer2">
                        <p class="text-gray-600">We aim to respond to all inquiries within 24-48 hours during business days. For urgent technical issues, we prioritize faster response times.</p>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg">
                    <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(3)">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold">Can I suggest new features for the app?</h3>
                            <svg class="w-5 h-5 transform transition-transform" id="arrow3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="hidden px-6 pb-6" id="answer3">
                        <p class="text-gray-600">Absolutely! We love hearing from our users. Please use the contact form and select "App Feedback" to share your feature suggestions. We carefully consider all user feedback for future updates.</p>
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

        // Contact form handling
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const messageDiv = document.getElementById('form-message');
            
            // Simulate form submission (replace with actual backend endpoint)
            messageDiv.className = 'mt-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg';
            messageDiv.textContent = 'Thank you for your message! We will get back to you soon.';
            messageDiv.classList.remove('hidden');
            
            // Reset form
            this.reset();
            
            // Hide message after 5 seconds
            setTimeout(() => {
                messageDiv.classList.add('hidden');
            }, 5000);
        });
    </script>
    
    <script src="/assets/js/app.js"></script>
</body>
</html>
