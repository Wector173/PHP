<?php
declare(strict_types=1);
class Order
{
    public string $customer;
    public string $email;
    public string $phone;
    public string $address;
    public string $id; // Уникальный идентификатор заказа (orders.order_id).
    public string $created;
    /** @var array<int, int> item ID => quantity */
    public array $items;

    public function __construct(string $customer = '', string $email = '', string $phone = '',
        string $address = '', string $id = '', string $created = '', array $items = [])
    {
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->id = $id;
        $this->created = $created;
        $this->items = $items;
    }

    public static function fromRow(array $row): self
    {
        return new self((string)$row['customer'], (string)$row['email'], (string)$row['phone'],
            (string)$row['address'], (string)$row['order_id'], (string)$row['created']);
    }
}
