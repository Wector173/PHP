<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/add_item_to_catalog'); exit; }
try {
    $title = Cleaner::str($_POST['title'] ?? '');
    $author = Cleaner::str($_POST['author'] ?? '');
    $pubyear = filter_var($_POST['pubyear'] ?? null, FILTER_VALIDATE_INT);
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
    if ($title === '' || $author === '' || $pubyear === false || $price === false ||
        $pubyear < 1 || $pubyear > (int)date('Y') || $price <= 0) {
        throw new InvalidArgumentException('Проверьте название, автора, год и цену.');
    }
    Eshop::addItemToCatalog(new Book($title, $author, (float)$price, (int)$pubyear));
    header('Location: /admin/add_item_to_catalog?saved=1');
    exit;
} catch (Throwable $exception) {
    http_response_code(400);
    require APP_DIR . '__header.php';
    echo '<div class="alert alert-error">' . e($exception->getMessage()) . '</div><p><a href="/admin/add_item_to_catalog">Вернуться к форме</a></p>';
    require APP_DIR . '__footer.php';
}
