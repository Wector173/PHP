<?php
declare(strict_types=1);

// Router for PHP's built-in development server.
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$file = __DIR__ . (string)$uri;

if ($uri !== '/' && is_file($file)) {
    return false; // Let the server return existing CSS, images and other static files.
}

require __DIR__ . '/index.php';
