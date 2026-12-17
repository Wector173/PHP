<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Книжный магазин E-Shop</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/catalog">E-Shop <span>Книжный магазин</span></a>
        <nav class="main-nav" aria-label="Основная навигация">
            <a href="/catalog">Каталог</a>
            <a href="/basket">Корзина (<?= Basket::count() ?>)</a>
            <?php if (Eshop::isAdmin()): ?>
                <a href="/admin">Админ-панель</a><a href="/admin/logout">Выйти</a>
            <?php else: ?>
                <a href="/enter">Вход для администратора</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
