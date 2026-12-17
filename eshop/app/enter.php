<?php
if (Eshop::isAdmin()) { header('Location: /admin'); exit; }
?>
<section class="page-heading"><div><p class="eyebrow">Панель управления</p><h1>Вход администратора</h1></div></section>
<?php if (isset($_GET['error'])): ?><div class="alert alert-error">Неверный логин или пароль.</div><?php endif; ?>
<form class="form-card" action="/login" method="post">
    <label>Логин<input type="text" name="login" maxlength="80" required autocomplete="username"></label>
    <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="button" type="submit">Войти</button>
</form>
