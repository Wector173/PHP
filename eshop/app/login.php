<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /enter'); exit; }
$user = new User(Cleaner::str($_POST['login'] ?? ''), (string)($_POST['password'] ?? ''));
if (Eshop::logIn($user)) { header('Location: /admin'); exit; }
header('Location: /enter?error=1');
exit;
