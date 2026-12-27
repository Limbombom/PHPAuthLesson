<?php
declare(strict_types=1);

namespace AskonaLesson\Dto;

final readonly class User
{
    public function __construct(
        public int     $id,
        public string  $login,
        public string  $email,
        public ?string $firstName,
        public ?string $lastName,
        public string  $dateCreate,
    ){}

    public static function fromRow(array $row): self
    {
        return new self(
            (int)$row['ID'],
            (string)$row['LOGIN'],
            (string)$row['EMAIL'],
            $row['FIRST_NAME'] ?? null,
            $row['LAST_NAME'] ?? null,
            (string)$row['DATE_CREATE'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'login' => $this->login,
            'email' => $this->email,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'date_create' => $this->dateCreate,
        ];
    }
}
