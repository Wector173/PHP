<section class="page-heading"><div><p class="eyebrow">Управление магазином</p><h1>Администрирование</h1><p class="muted">Вы вошли как <?= e($_SESSION['admin']['login'] ?? '') ?>.</p></div></section>
<div class="admin-grid">
    <a class="admin-card" href="/admin/add_item_to_catalog"><strong>Добавить книгу</strong><span>Создать новую запись в каталоге</span></a>
    <a class="admin-card" href="/admin/orders"><strong>Заказы</strong><span>Просмотр заказов покупателей</span></a>
    <a class="admin-card" href="/admin/create_user"><strong>Создать администратора</strong><span>Добавить учётную запись в систему</span></a>
    <a class="admin-card" href="/admin/logout"><strong>Выйти</strong><span>Завершить сеанс администратора</span></a>
</div>
