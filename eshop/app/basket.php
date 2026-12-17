<?php
$rows = iterator_to_array(Eshop::getItemsFromBasket(), false);
$total = 0.0;
$totalQuantity = 0;
?>
<section class="page-heading"><div><p class="eyebrow">Ваш выбор</p><h1>Корзина</h1><p class="muted">Проверьте товары перед оформлением заказа.</p></div><a class="button button-secondary" href="/catalog">Продолжить покупки</a></section>
<?php if ($rows === []): ?>
    <div class="empty-state"><h2>Корзина пуста</h2><p>Добавьте книги из каталога, чтобы оформить заказ.</p><a href="/catalog" class="button">Перейти в каталог</a></div>
<?php else: ?>
<div class="table-wrap"><table>
<thead><tr><th>Название</th><th>Автор</th><th>Год</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $book):
    $lineTotal = $book->price * $book->quantity;
    $total += $lineTotal;
    $totalQuantity += $book->quantity;
?>
<tr>
    <td><?= e($book->title) ?></td><td><?= e($book->author) ?></td><td><?= e($book->pubyear) ?></td>
    <td><?= number_format($book->price, 2, ',', ' ') ?> ₽</td><td><?= e($book->quantity) ?></td>
    <td><?= number_format($lineTotal, 2, ',', ' ') ?> ₽</td>
    <td><form action="/remove_item_from_basket" method="post"><input type="hidden" name="id" value="<?= e($book->id) ?>"><button class="button button-danger" type="submit">Удалить</button></form></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<div class="basket-summary"><p>Всего экземпляров: <strong><?= $totalQuantity ?></strong></p><p class="total-price">Итого: <?= number_format($total, 2, ',', ' ') ?> ₽</p><a href="/create_order" class="button">Оформить заказ</a></div>
<?php endif; ?>
