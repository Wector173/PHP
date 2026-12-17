<?php $books = Eshop::getItemsFromCatalog(); ?>
<section class="page-heading">
    <div><p class="eyebrow">Книжный магазин</p><h1>Каталог книг</h1><p class="muted">Выберите книги и добавьте их в корзину.</p></div>
    <?php if (Eshop::isAdmin()): ?><a class="button button-secondary" href="/admin/add_item_to_catalog">Добавить книгу</a><?php endif; ?>
</section>
<?php if (isset($_GET['ordered'])): ?><div class="alert alert-success">Заказ успешно оформлен. Спасибо за покупку!</div><?php endif; ?>
<div class="book-grid">
<?php $hasBooks = false; foreach ($books as $book): $hasBooks = true; ?>
    <article class="book-card">
        <div class="book-cover" aria-hidden="true">BOOK</div>
        <div class="book-info">
            <h2><?= e($book->title) ?></h2><p class="muted"><?= e($book->author) ?></p>
            <p class="book-year">Год издания: <?= e($book->pubyear) ?></p>
            <div class="book-card-bottom">
                <strong><?= number_format($book->price, 2, ',', ' ') ?> ₽</strong>
                <form action="/add_item_to_basket" method="post">
                    <input type="hidden" name="id" value="<?= e($book->id) ?>">
                    <button class="button" type="submit">В корзину</button>
                </form>
            </div>
        </div>
    </article>
<?php endforeach; ?>
<?php if (!$hasBooks): ?>
    <div class="empty-state"><h2>Каталог пока пуст</h2><p>Администратор может добавить первые книги через панель управления.</p><a href="/enter" class="button button-secondary">Вход администратора</a></div>
<?php endif; ?>
</div>
