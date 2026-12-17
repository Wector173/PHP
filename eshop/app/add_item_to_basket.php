<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /catalog'); exit; }
$itemId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
try {
    if (!$itemId || $itemId < 1) throw new InvalidArgumentException('Не выбран корректный товар.');
    Eshop::addItemToBasket($itemId);
    header('Location: /basket?added=1');
    exit;
} catch (Throwable $exception) {
    http_response_code(400);
    require APP_DIR . '__header.php';
    echo '<div class="alert alert-error">' . e($exception->getMessage()) . '</div><p><a href="/catalog">Вернуться в каталог</a></p>';
    require APP_DIR . '__footer.php';
}
