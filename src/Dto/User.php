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
        public ?string $secondName,
        public string  $dateCreate,
    ){}

    public static function fromRow(array $row): self
    {
        return new self(
            (int)$row['ID'],
            (string)$row['LOGIN'],
            (string)$row['EMAIL'],
            $row['FIRST_NAME'] ?? null,
            $row['SECOND_NAME'] ?? null,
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
            'second_name' => $this->secondName,
            'date_create' => $this->dateCreate,
        ];
    }
}
