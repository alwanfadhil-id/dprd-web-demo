<?php

// Simple Laravel-like router
require_once __DIR__ . '/../app/bootstrap.php';

// Get the requested URI
$uri = $_SERVER['REQUEST_URI'];
$uri = parse_url($uri, PHP_URL_PATH);

// Simple routing
if ($uri === '/' || $uri === '') {
    // Load the main page
    require_once __DIR__ . '/../resources/views/welcome.blade.php';
} else {
    // 404 for other routes
    http_response_code(404);
    echo '404 - Page Not Found';
}
