<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /basket'); exit; }
$itemId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($itemId && $itemId > 0) Eshop::removeItemFromBasket($itemId);
header('Location: /basket?removed=1');
exit;
