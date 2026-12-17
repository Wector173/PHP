<?php
declare(strict_types=1);

$path = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';

$protected = [
    '/admin', '/admin/add_item_to_catalog', '/admin/save_item_to_catalog',
    '/admin/orders', '/admin/create_user', '/admin/save_user', '/admin/logout'
];
if (in_array($path, $protected, true) && !Eshop::isAdmin()) {
    header('Location: /enter');
    exit;
}
if ($path === '/enter' && Eshop::isAdmin()) {
    header('Location: /admin');
    exit;
}

// Обработчики POST и редиректы выполняются до вывода HTML.
$actions = [
    '/add_item_to_basket' => APP_DIR . 'add_item_to_basket.php',
    '/remove_item_from_basket' => APP_DIR . 'remove_item_from_basket.php',
    '/save_order' => APP_DIR . 'save_order.php',
    '/login' => APP_DIR . 'login.php',
    '/logout' => APP_DIR . 'logout.php',
    '/admin/save_item_to_catalog' => ADMIN_DIR . 'save_item_to_catalog.php',
    '/admin/save_user' => ADMIN_DIR . 'save_user.php',
    '/admin/logout' => ADMIN_DIR . 'logout.php',
];
if (isset($actions[$path])) {
    require $actions[$path];
    exit;
}

$pages = [
    '/' => APP_DIR . 'catalog.php',
    '/index.php' => APP_DIR . 'catalog.php',
    '/catalog' => APP_DIR . 'catalog.php',
    '/basket' => APP_DIR . 'basket.php',
    '/create_order' => APP_DIR . 'create_order.php',
    '/enter' => APP_DIR . 'enter.php',
    '/admin' => ADMIN_DIR . 'admin.php',
    '/admin/add_item_to_catalog' => ADMIN_DIR . 'add_item_to_catalog.php',
    '/admin/orders' => ADMIN_DIR . 'orders.php',
    '/admin/create_user' => ADMIN_DIR . 'create_user.php',
];

if (!isset($pages[$path])) {
    http_response_code(404);
}

require APP_DIR . '__header.php';
if (isset($pages[$path])) {
    require $pages[$path];
} else {
    require APP_DIR . '404.php';
}
require APP_DIR . '__footer.php';
