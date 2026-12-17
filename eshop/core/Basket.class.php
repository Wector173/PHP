<?php
declare(strict_types=1);

class Basket
{
    private const COOKIE_NAME = 'eshop';
    private const COOKIE_LIFETIME = 2592000; // 30 days
    private static array $items = [];

    public static function init(): void
    {
        self::$items = self::read();
        if (empty(self::$items['order-id'])) {
            self::create();
            return;
        }

        $normalized = ['order-id' => (string)self::$items['order-id']];
        foreach (self::$items as $key => $quantity) {
            if ($key === 'order-id') continue;
            $id = (int)$key;
            $qty = (int)$quantity;
            if ($id > 0 && $qty > 0) $normalized[$id] = min($qty, 99);
        }
        self::$items = $normalized;
        self::save();
    }

    public static function create(): void
    {
        self::$items = ['order-id' => bin2hex(random_bytes(16))];
        self::save();
    }

    public static function read(): array
    {
        if (empty($_COOKIE[self::COOKIE_NAME])) return [];
        $decoded = json_decode((string)$_COOKIE[self::COOKIE_NAME], true);
        if (!is_array($decoded)) return [];

        $orderId = $decoded['order-id'] ?? '';
        if (!is_string($orderId) || !preg_match('/^[a-f0-9]{32}$/', $orderId)) return [];

        $basket = ['order-id' => $orderId];
        foreach ($decoded as $key => $value) {
            if ($key === 'order-id') continue;
            $id = filter_var((string)$key, FILTER_VALIDATE_INT);
            $qty = filter_var($value, FILTER_VALIDATE_INT);
            if ($id !== false && $id > 0 && $qty !== false && $qty > 0) {
                $basket[(int)$id] = min((int)$qty, 99);
            }
        }
        return $basket;
    }

    public static function add(int $itemId, int $quantity = 1): void
    {
        if ($itemId <= 0 || $quantity <= 0) {
            throw new InvalidArgumentException('Некорректный товар или количество.');
        }
        if (empty(self::$items['order-id'])) self::create();
        self::$items[$itemId] = min(99, (int)(self::$items[$itemId] ?? 0) + $quantity);
        self::save();
    }

    public static function remove(int $itemId): void
    {
        unset(self::$items[$itemId]);
        self::save();
    }

    public static function save(): void
    {
        $json = json_encode(self::$items, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie(self::COOKIE_NAME, $json, [
            'expires' => time() + self::COOKIE_LIFETIME,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE[self::COOKIE_NAME] = $json;
    }

    public static function getItems(): array
    {
        $items = self::$items;
        unset($items['order-id']);
        return $items;
    }

    public static function getOrderId(): string { return (string)(self::$items['order-id'] ?? ''); }
    public static function count(): int { return array_sum(self::getItems()); }
    public static function isEmpty(): bool { return self::getItems() === []; }
}
