<?php
declare(strict_types=1);
class User
{
    public int $id;
    public string $login;
    public string $password; // Plain text before login/registration; hash after loading from DB.
    public string $email;
    public string $created;

    public function __construct(string $login = '', string $password = '', string $email = '',
        int $id = 0, string $created = '')
    {
        $this->id = $id;
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
        $this->created = $created;
    }

    public static function fromRow(array $row): self
    {
        return new self((string)$row['login'], (string)$row['password'], (string)$row['email'],
            (int)$row['id'], (string)$row['created']);
    }
}
