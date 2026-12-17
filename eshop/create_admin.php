<?php
declare(strict_types=1);

// Первичная регистрация администратора доступна только из командной строки.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found\n");
}

require_once __DIR__ . '/core/init.php';

$login = trim((string)readline('Логин администратора: '));
$email = trim((string)readline('Email администратора: '));
$password = (string)readline('Пароль (не менее 8 символов): ');

if ($login === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    fwrite(STDERR, "Ошибка: проверьте логин, email и длину пароля.\n");
    exit(1);
}

try {
    Eshop::userAdd(new User($login, $password, $email));
    fwrite(STDOUT, "Администратор успешно создан. Теперь можно войти на /enter.\n");
} catch (Throwable $exception) {
    fwrite(STDERR, "Не удалось создать администратора: " . $exception->getMessage() . "\n");
    exit(1);
}
