<?php
declare(strict_types=1);

define('ROOT_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('CORE_DIR', ROOT_DIR . 'core' . DIRECTORY_SEPARATOR);
define('APP_DIR', ROOT_DIR . 'app' . DIRECTORY_SEPARATOR);
define('ADMIN_DIR', APP_DIR . 'admin' . DIRECTORY_SEPARATOR);

set_include_path(implode(PATH_SEPARATOR, [CORE_DIR, APP_DIR, ADMIN_DIR, get_include_path()]));
spl_autoload_register(static function (string $class): void {
    $file = CORE_DIR . $class . '.class.php';
    if (is_file($file)) require_once $file;
});

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
}

const DB = [
    'HOST' => 'localhost',
    'USER' => 'root',
    'PASS' => '',
    'NAME' => 'eshop',
    'CHARSET' => 'utf8mb4',
];

// Измените настройки подключения под свой локальный MySQL.
Eshop::init(DB);
Basket::init();

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
