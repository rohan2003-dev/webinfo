<?php
// router.php for PHP built-in web server: php -S localhost:8000 router.php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$trimmed = rtrim($uri, '/');

// 1. If it's a real file (CSS, JS, image, font, etc.), serve directly
if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

// 2. Exact PHP file matching clean URL (e.g. /products/ecommerce-solutions -> products/ecommerce-solutions.php)
if ($trimmed !== '' && file_exists(__DIR__ . $trimmed . '.php')) {
    include __DIR__ . $trimmed . '.php';
    exit;
}

// 3. Exact Directory matching with index.php (e.g. /products or /)
if (is_dir(__DIR__ . $trimmed) && file_exists(__DIR__ . $trimmed . '/index.php')) {
    include __DIR__ . $trimmed . '/index.php';
    exit;
}

// 4. Root homepage
if ($uri === '/' || $uri === '') {
    include __DIR__ . '/index.php';
    exit;
}

// 5. 404 handler
http_response_code(404);
if (file_exists(__DIR__ . '/404.php')) {
    include __DIR__ . '/404.php';
} else {
    echo "404 Not Found";
}
exit;
