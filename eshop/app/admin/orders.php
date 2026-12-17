<section class="page-heading"><div><p class="eyebrow">Продажи</p><h1>Поступившие заказы</h1></div><a href="/admin" class="button button-secondary">Назад в админку</a></section>
<?php
$orders = Eshop::getOrders();
$hasOrders = false;
foreach ($orders as $order):
    $hasOrders = true;
    $items = iterator_to_array(Eshop::getOrderedItems($order->id), false);
    $total = 0.0;
?>
<article class="order-card">
    <h2>Заказ № <?= e($order->id) ?></h2>
    <div class="order-meta">
        <p><b>Заказчик:</b> <?= e($order->customer) ?></p>
        <p><b>Email:</b> <?= e($order->email) ?></p>
        <p><b>Телефон:</b> <?= e($order->phone) ?></p>
        <p><b>Адрес:</b> <?= e($order->address) ?></p>
        <p><b>Дата:</b> <?= e($order->created) ?></p>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Книга</th><th>Автор</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead>
        <tbody>
        <?php foreach ($items as $book): $line = $book->price * $book->quantity; $total += $line; ?>
            <tr><td><?= e($book->title) ?></td><td><?= e($book->author) ?></td>
                <td><?= number_format($book->price, 2, ',', ' ') ?> ₽</td><td><?= e($book->quantity) ?></td>
                <td><?= number_format($line, 2, ',', ' ') ?> ₽</td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="total-price">Сумма заказа: <?= number_format($total, 2, ',', ' ') ?> ₽</p>
</article>
<?php endforeach; ?>
<?php if (!$hasOrders): ?><div class="empty-state"><h2>Заказов пока нет</h2><p>Новые заказы появятся здесь.</p></div><?php endif; ?>
