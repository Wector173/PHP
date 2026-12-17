<section class="page-heading"><div><p class="eyebrow">Пользователи</p><h1>Создать администратора</h1></div><a href="/admin" class="button button-secondary">Назад</a></section>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Администратор успешно создан.</div><?php endif; ?>
<form class="form-card" action="/admin/save_user" method="post">
    <label>Логин<input type="text" name="login" maxlength="80" required autocomplete="off"></label>
    <label>Пароль<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
    <label>Email<input type="email" name="email" maxlength="190" required></label>
    <button class="button" type="submit">Создать пользователя</button>
</form>
