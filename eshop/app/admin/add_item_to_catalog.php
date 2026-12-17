<section class="page-heading"><div><p class="eyebrow">Каталог</p><h1>Добавить книгу</h1></div><a href="/admin" class="button button-secondary">Назад</a></section>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Книга добавлена в каталог.</div><?php endif; ?>
<form class="form-card" action="/admin/save_item_to_catalog" method="post">
    <label>Название книги<input type="text" name="title" maxlength="255" required></label>
    <label>Автор<input type="text" name="author" maxlength="180" required></label>
    <label>Год издания<input type="number" name="pubyear" min="1" max="<?= (int)date('Y') ?>" required></label>
    <label>Цена, ₽<input type="number" name="price" min="0.01" step="0.01" required></label>
    <button class="button" type="submit">Добавить книгу</button>
</form>
