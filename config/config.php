<?php
/**
 * Cấu hình chung cho website FaceDia
 */

// Thông tin website
define('SITE_URL', 'https://facedia.com');
define('SITE_NAME', 'FaceDia');
define('SITE_AUTHOR', 'FaceDia Labs');

// Thông tin nhà phát triển
define('DEVELOPER_NAME', 'FaceDia Labs');
define('DEVELOPER_EMAIL', 'contact@facedia.com');
define('DEVELOPER_ADDRESS', 'Bình Hàng Trung, Cao Lãnh, Đồng Tháp, VN');
define('DEVELOPER_COUNTRY', 'Vietnam');

// Thông tin ứng dụng
define('APP_PACKAGE_ID', 'vn.sun.studio.face.diagnose');
define('GOOGLE_PLAY_URL', 'https://play.google.com/store/apps/details?id=' . APP_PACKAGE_ID);

// Supported languages
$supportedLanguages = [
    'en' => ['name' => 'English', 'flag' => '🇺🇸', 'dir' => 'ltr']
];

// Xác định ngôn ngữ hiện tại
function detectLanguage() {
    // Nếu có tham số lang trong URL
    if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $GLOBALS['supportedLanguages'])) {
        return $_GET['lang'];
    }
    
    // Nếu có session
    if (isset($_SESSION['lang']) && array_key_exists($_SESSION['lang'], $GLOBALS['supportedLanguages'])) {
        return $_SESSION['lang'];
    }
    
    // Detect từ Accept-Language header
    if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
        $browserLangs = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
        foreach ($browserLangs as $lang) {
            $lang = substr(trim($lang), 0, 2);
            if (array_key_exists($lang, $GLOBALS['supportedLanguages'])) {
                return $lang;
            }
        }
    }
    
    // Mặc định tiếng Anh
    return 'en';
}

$currentLang = detectLanguage();

// Đường dẫn ảnh và tài nguyên
define('ASSETS_PATH', '/assets');
define('IMAGES_PATH', ASSETS_PATH . '/images');
define('CSS_PATH', ASSETS_PATH . '/css');
define('JS_PATH', ASSETS_PATH . '/js');

// SEO Meta data cơ bản
define('DEFAULT_TITLE', 'FaceDia - AI Acne Diagnostic Scan');
define('DEFAULT_DESCRIPTION', 'Diagnose facial skin problems and acne types using advanced AI technology. Get personalized treatment recommendations with FaceDia.');
define('DEFAULT_KEYWORDS', 'acne diagnosis, AI skincare, facial analysis, acne detection, skin problems, acne treatment, AI dermatology, face scan');

// Social Media Links  
define('FACEBOOK_URL', 'https://facebook.com/vn.facedia.labs');
define('TWITTER_URL', '#');
define('INSTAGRAM_URL', '#');

// Video URLs
define('VIDEO_EN_URL', 'https://youtu.be/JMj_rcOyDIM');
define('VIDEO_VI_URL', 'https://youtu.be/Z1mB2E7_IuQ');

// App Statistics
define('APP_DOWNLOADS', '10K+');
define('APP_RATING', '3.7★');
define('APP_FEATURES', '6+');

// Timezone
date_default_timezone_set('UTC');

// Menu navigation
$mainMenu = [
    'home' => ['url' => '/', 'icon' => '🏠'],
    'about' => ['url' => '/about', 'icon' => '👥'],
    'features' => ['url' => '/features', 'icon' => '⚡'],
    'screenshots' => ['url' => '/screenshots', 'icon' => '📱'],
    'download' => ['url' => '/download', 'icon' => '📥'],
    'contact' => ['url' => '/contact', 'icon' => '📞']
];

// Structured Data cho Organization
$organizationSchema = [
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "name" => SITE_AUTHOR,
    "url" => SITE_URL,
    "logo" => SITE_URL . "/assets/images/logo.png",
    "sameAs" => [
        GOOGLE_PLAY_URL
    ]
];

// Structured Data cho WebSite
$websiteSchema = [
    "@context" => "https://schema.org",
    "@type" => "WebSite",
    "name" => SITE_NAME,
    "url" => SITE_URL,
    "potentialAction" => [
        "@type" => "SearchAction",
        "target" => SITE_URL . "/search?q={search_term_string}",
        "query-input" => "required name=search_term_string"
    ]
];
?>
