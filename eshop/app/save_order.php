<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /basket'); exit; }
try {
    $customer = Cleaner::str($_POST['customer'] ?? '');
    $email = Cleaner::email($_POST['email'] ?? '');
    $phone = Cleaner::str($_POST['phone'] ?? '');
    $address = Cleaner::str($_POST['address'] ?? '');
    if ($customer === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $address === '') {
        throw new InvalidArgumentException('Проверьте заполнение всех полей заказа.');
    }
    Eshop::saveOrder(new Order($customer, $email, $phone, $address));
    header('Location: /catalog?ordered=1');
    exit;
} catch (Throwable $exception) {
    http_response_code(400);
    require APP_DIR . '__header.php';
    echo '<div class="alert alert-error">' . e($exception->getMessage()) . '</div><p><a href="/create_order">Вернуться к оформлению заказа</a></p>';
    require APP_DIR . '__footer.php';
}
