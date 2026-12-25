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
        public string  $date_create,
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
            'ID' => $this->id,
            'LOGIN' => $this->login,
            'EMAIL' => $this->email,
            'FIRST_NAME' => $this->firstName,
            'SECOND_NAME' => $this->secondName,
            'DATE_CREATE' => $this->date_create,
        ];
    }
}
