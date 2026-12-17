<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/create_user'); exit; }
try {
    $login = Cleaner::str($_POST['login'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $email = Cleaner::email($_POST['email'] ?? '');
    if ($login === '' || strlen($password) < 8 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Укажите логин, пароль не короче 8 символов и корректный email.');
    }
    Eshop::userAdd(new User($login, $password, $email));
    header('Location: /admin/create_user?saved=1');
    exit;
} catch (Throwable $exception) {
    http_response_code(400);
    require APP_DIR . '__header.php';
    echo '<div class="alert alert-error">' . e($exception->getMessage()) . '</div><p><a href="/admin/create_user">Вернуться к форме</a></p>';
    require APP_DIR . '__footer.php';
}
