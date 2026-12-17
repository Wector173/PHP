<?php
declare(strict_types=1);
class Book
{
    public int $id;
    public string $title;
    public string $author;
    public float $price;
    public int $pubyear;
    public int $quantity;

    public function __construct(string $title = '', string $author = '', float $price = 0.0,
        int $pubyear = 0, int $id = 0, int $quantity = 1)
    {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
        $this->pubyear = $pubyear;
        $this->quantity = $quantity;
    }

    public static function fromRow(array $row): self
    {
        return new self((string)$row['title'], (string)$row['author'], (float)$row['price'],
            (int)$row['pubyear'], (int)$row['id'], isset($row['quantity']) ? (int)$row['quantity'] : 1);
    }
}
