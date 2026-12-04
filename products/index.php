<?php
// Fallback router if webserver directs /products/* to products/index.php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
$path = trim($uri, '/');

// Check if request is for a specific sub-page under products (e.g. products/ecommerce-solutions)
if (preg_match('#^products/([^/]+)$#', $path, $matches)) {
    $targetFile = __DIR__ . '/' . $matches[1] . '.php';
    if (file_exists($targetFile)) {
        require $targetFile;
        exit;
    }
}

// Otherwise, serve the All Products catalog
require __DIR__ . '/../products.php';

