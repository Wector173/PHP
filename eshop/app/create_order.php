<?php if (Basket::isEmpty()): ?>
<div class="empty-state"><h1>Корзина пуста</h1><a class="button" href="/catalog">Вернуться в каталог</a></div>
<?php else: ?>
<section class="page-heading"><div><p class="eyebrow">Покупка</p><h1>Оформление заказа</h1></div></section>
<form class="form-card" action="/save_order" method="post">
    <label>ФИО заказчика<input type="text" name="customer" maxlength="180" required autocomplete="name"></label>
    <label>Email<input type="email" name="email" maxlength="190" required autocomplete="email"></label>
    <label>Телефон<input type="tel" name="phone" maxlength="40" required autocomplete="tel"></label>
    <label>Адрес доставки<textarea name="address" maxlength="255" rows="3" required autocomplete="street-address"></textarea></label>
    <button class="button" type="submit">Подтвердить заказ</button>
</form>
<?php endif; ?>
