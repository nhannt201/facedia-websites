<?php
/**
 * Helper functions cho website FaceDia
 */

/**
 * Lấy URL hiện tại
 */
function getCurrentUrl() {
    if (!isset($_SERVER['HTTP_HOST'])) {
        return SITE_URL;
    }
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Create URL - English only
 */
function langUrl($path = '', $lang = null) {
    $baseUrl = rtrim(SITE_URL, '/');
    $path = ltrim($path, '/');
    
    return $baseUrl . '/' . $path;
}

/**
 * Get image URL - English only
 */
function getImageUrl($filename, $lang = null) {
    // Always use English images
    return IMAGES_PATH . '/en/' . $filename;
}

/**
 * Kiểm tra file ảnh có tồn tại
 */
function imageExists($filename, $lang = null) {
    global $currentLang;
    $language = $lang ?? $currentLang;
    $path = 'assets/images/' . $language . '/' . $filename;
    return file_exists($path);
}

/**
 * Lấy danh sách ảnh screenshot
 */
function getScreenshots($lang = null) {
    // Always use English folder for screenshots
    $possibleDirs = [
        $_SERVER['DOCUMENT_ROOT'] . '/assets/images/en/',
        dirname(__DIR__) . '/assets/images/en/',
        'assets/images/en/'
    ];
    
    $screenshots = [];
    $dir = null;
    
    foreach ($possibleDirs as $testDir) {
        if (is_dir($testDir)) {
            $dir = $testDir;
            break;
        }
    }
    
    if ($dir && is_dir($dir)) {
        $files = scandir($dir);
        foreach($files as $file) {
            if (preg_match('/\.(jpg|jpeg|png)$/i', $file)) {
                $screenshots[] = $file;
            }
        }
    }
    
    // If no screenshots found, use logo as fallback
    if (empty($screenshots)) {
        return ['logo.png'];
    }
    
    return array_slice($screenshots, 0, 12); // Limit to 12 images
}

/**
 * Tạo meta tags cho SEO
 */
function generateMetaTags($title, $description, $keywords = '', $image = null, $url = null) {
    global $currentLang;
    
    $title = htmlspecialchars($title);
    $description = htmlspecialchars($description);
    $keywords = htmlspecialchars($keywords);
    $url = $url ?? getCurrentUrl();
    $image = $image ?? SITE_URL . '/assets/images/logo.png';
    
    echo '<title>' . $title . '</title>' . "\n";
    echo '<meta name="description" content="' . $description . '">' . "\n";
    if ($keywords) {
        echo '<meta name="keywords" content="' . $keywords . '">' . "\n";
    }
    echo '<link rel="canonical" href="' . $url . '">' . "\n";
    
    // Open Graph
    echo '<meta property="og:title" content="' . $title . '">' . "\n";
    echo '<meta property="og:description" content="' . $description . '">' . "\n";
    echo '<meta property="og:image" content="' . $image . '">' . "\n";
    echo '<meta property="og:url" content="' . $url . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    
    // Twitter
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . $title . '">' . "\n";
    echo '<meta name="twitter:description" content="' . $description . '">' . "\n";
    echo '<meta name="twitter:image" content="' . $image . '">' . "\n";
}

/**
 * Tạo breadcrumb
 */
function generateBreadcrumb($items) {
    $schema = [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => []
    ];
    
    echo '<nav aria-label="Breadcrumb" class="mb-8">';
    echo '<div class="bg-white/10 backdrop-blur-sm rounded-lg px-4 py-3">';
    echo '<ol class="flex space-x-2 text-sm text-white">';
    
    foreach ($items as $index => $item) {
        $position = $index + 1;
        $schema["itemListElement"][] = [
            "@type" => "ListItem",
            "position" => $position,
            "name" => $item['name'],
            "item" => isset($item['url']) ? SITE_URL . $item['url'] : null
        ];
        
        echo '<li class="flex items-center">';
        if (isset($item['url'])) {
            echo '<a href="' . $item['url'] . '" class="hover:text-yellow-300 transition-colors">' . htmlspecialchars($item['name']) . '</a>';
        } else {
            echo '<span class="text-yellow-300 font-medium">' . htmlspecialchars($item['name']) . '</span>';
        }
        
        if ($index < count($items) - 1) {
            echo '<svg class="w-4 h-4 mx-2 text-white/60" fill="currentColor" viewBox="0 0 20 20">';
            echo '<path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>';
            echo '</svg>';
        }
        echo '</li>';
    }
    
    echo '</ol>';
    echo '</div>';
    echo '</nav>';
    
    // Thêm structured data
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</script>';
}

// Create alias function for backward compatibility
function breadcrumb($items) {
    generateBreadcrumb($items);
}

/**
 * Tạo language selector
 */
function generateLanguageSelector() {
    global $supportedLanguages, $currentLang;
    
    echo '<div class="relative">';
    echo '<select onchange="window.location.href=updateUrlLanguage(this.value)" class="bg-transparent text-white border border-white/30 rounded-md px-3 py-1 text-sm">';
    
    foreach($supportedLanguages as $langCode => $langInfo) {
        $selected = $currentLang == $langCode ? 'selected' : '';
        echo '<option value="' . $langCode . '" ' . $selected . ' class="bg-gray-900 text-white">';
        echo $langInfo['flag'] . ' ' . $langInfo['name'];
        echo '</option>';
    }
    
    echo '</select>';
    echo '</div>';
    
    echo '<script>';
    echo 'function updateUrlLanguage(lang) {';
    echo '  const url = new URL(window.location);';
    echo '  if (lang === "en") {';
    echo '    url.searchParams.delete("lang");';
    echo '  } else {';
    echo '    url.searchParams.set("lang", lang);';
    echo '  }';
    echo '  return url.toString();';
    echo '}';
    echo '</script>';
}

/**
 * Escape HTML
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Tạo structured data cho trang
 */
function generatePageSchema($type, $data) {
    $schema = array_merge([
        "@context" => "https://schema.org",
        "@type" => $type
    ], $data);
    
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</script>';
}

/**
 * Tạo App Schema structured data
 */
function generateAppSchema($type, $data) {
    $schema = array_merge([
        "@context" => "https://schema.org",
        "@type" => $type
    ], $data);
    
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</script>';
}
?>
