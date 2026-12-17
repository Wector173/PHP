<?php
declare(strict_types=1);

class Eshop
{
    private static ?PDO $db = null;

    public static function init(array $settings): void
    {
        if (self::$db instanceof PDO) return;
        $host = $settings['HOST'] ?? 'localhost';
        $name = $settings['NAME'] ?? 'eshop';
        $charset = $settings['CHARSET'] ?? 'utf8mb4';
        $dsn = "mysql:host={$host};dbname={$name};charset={$charset}";
        self::$db = new PDO($dsn, (string)($settings['USER'] ?? ''), (string)($settings['PASS'] ?? ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    private static function db(): PDO
    {
        if (!(self::$db instanceof PDO)) throw new RuntimeException('Сначала необходимо вызвать Eshop::init().');
        return self::$db;
    }

    private static function call(string $procedure, array $params = []): PDOStatement
    {
        // Procedure names are internal constants; user-supplied values use bound parameters.
        $marks = implode(', ', array_fill(0, count($params), '?'));
        $stmt = self::db()->prepare('CALL ' . $procedure . '(' . $marks . ')');
        $stmt->execute(array_values($params));
        return $stmt;
    }

    private static function makeIterator(array $rows, string $class): IteratorIterator
    {
        $objects = [];
        foreach ($rows as $row) $objects[] = $class::fromRow($row);
        return new IteratorIterator(new ArrayIterator($objects));
    }

    public static function addItemToCatalog(Book $book): bool
    {
        $stmt = self::call('spAddItemToCatalog', [$book->title, $book->author, $book->price, $book->pubyear]);
        $stmt->closeCursor();
        return true;
    }

    public static function getItemsFromCatalog(): IteratorIterator
    {
        $stmt = self::call('spGetCatalog');
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();
        return self::makeIterator($rows, Book::class);
    }

    public static function findCatalogItem(int $id): ?Book
    {
        foreach (self::getItemsFromCatalog() as $book) {
            if ($book->id === $id) return $book;
        }
        return null;
    }

    public static function addItemToBasket(int $itemId, int $quantity = 1): void
    {
        if (self::findCatalogItem($itemId) === null) throw new RuntimeException('Товар не найден в каталоге.');
        Basket::add($itemId, $quantity);
    }

    public static function removeItemFromBasket(int $itemId): void
    {
        Basket::remove($itemId);
    }

    public static function getItemsFromBasket(): IteratorIterator
    {
        $payload = [];
        foreach (Basket::getItems() as $id => $quantity) {
            $payload[] = ['item_id' => (int)$id, 'quantity' => (int)$quantity];
        }
        if ($payload === []) return new IteratorIterator(new ArrayIterator([]));

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $stmt = self::call('spGetItemsForBasket', [$json]);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        $books = [];
        foreach ($rows as $row) $books[] = Book::fromRow($row);
        return new IteratorIterator(new ArrayIterator($books));
    }

    public static function saveOrder(Order $order): bool
    {
        $items = Basket::getItems();
        if ($items === []) throw new RuntimeException('Нельзя оформить пустую корзину.');

        $order->id = Basket::getOrderId();
        $order->created = $order->created !== '' ? $order->created : date('Y-m-d H:i:s');
        $order->items = $items;

        $jsonItems = [];
        foreach ($items as $itemId => $quantity) {
            $jsonItems[] = ['item_id' => (int)$itemId, 'quantity' => (int)$quantity];
        }
        $json = json_encode($jsonItems, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $db = self::db();
        $db->beginTransaction();
        try {
            $stmt = self::call('spSaveOrder', [
                $order->id, $order->customer, $order->email, $order->phone, $order->address, $order->created
            ]);
            $stmt->closeCursor();

            $stmt = self::call('spSaveOrderedItems', [$order->id, $json]);
            $stmt->closeCursor();

            $db->commit();
            Basket::create();
            return true;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) $db->rollBack();
            throw $exception;
        }
    }

    public static function getOrders(): IteratorIterator
    {
        $stmt = self::call('spGetOrders');
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();
        return self::makeIterator($rows, Order::class);
    }

    public static function getOrderedItems(string $orderId): IteratorIterator
    {
        $stmt = self::call('spGetOrderedItems', [$orderId]);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();
        $books = [];
        foreach ($rows as $row) $books[] = Book::fromRow($row);
        return new IteratorIterator(new ArrayIterator($books));
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userAdd(User $user): bool
    {
        if ($user->login === '' || $user->email === '' || $user->password === '') {
            throw new InvalidArgumentException('Заполните логин, пароль и email.');
        }
        $hash = self::createHash($user->password);
        $stmt = self::call('spSaveAdmin', [$user->login, $hash, $user->email]);
        $stmt->closeCursor();
        return true;
    }

    public static function userGet(User $user): User
    {
        $stmt = self::call('spGetAdmin', [$user->login]);
        $row = $stmt->fetch();
        $stmt->closeCursor();
        if (!$row) throw new RuntimeException('Пользователь не найден.');
        return User::fromRow($row);
    }

    public static function userCheck(User $user): bool
    {
        try {
            $storedUser = self::userGet($user);
            return password_verify($user->password, $storedUser->password);
        } catch (RuntimeException $exception) {
            return false;
        }
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin']['id'], $_SESSION['admin']['login']);
    }

    public static function logIn(User $user): bool
    {
        if (!self::userCheck($user)) return false;
        $storedUser = self::userGet($user);
        if (session_status() === PHP_SESSION_ACTIVE) session_regenerate_id(true);
        $_SESSION['admin'] = [
            'id' => $storedUser->id,
            'login' => $storedUser->login,
            'email' => $storedUser->email,
        ];
        return true;
    }

    public static function logOut(): void
    {
        unset($_SESSION['admin']);
        if (session_status() === PHP_SESSION_ACTIVE) session_regenerate_id(true);
    }
}
