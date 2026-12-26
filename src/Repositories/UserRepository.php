<?php
declare(strict_types=1);

namespace AskonaLesson\Repositories;

use AskonaLesson\Database\Connection;
use AskonaLesson\Dto\User;

final class UserRepository
{
    public function __construct(
        private readonly Connection $connection
    )
    {}

    public function create(
        string  $login,
        string  $email,
        string  $passwordHash,
        ?string $firstName,
        ?string $secondName,
    ): User
    {
        $this->connection->execute(
            'INSERT INTO users (LOGIN, EMAIL, HASH, FIRST_NAME, SECOND_NAME)
         VALUES (?, ?, ?, ?, ?)',
            [$login, $email, $passwordHash, $firstName, $secondName]
        );

        $user = $this->findById((int)$this->connection->lastInsertId());

        if ($user === null) {
            throw new \RuntimeException('Failed to load created user');
        }

        return $user;
    }

    public function getHashById(int $id): ?array
    {
        return $this->connection->fetchOne(
            'SELECT ID, HASH
            FROM users WHERE ID = ?',
            [$id]
        );
    }

    public function getHashByLogin(string $login): ?array
    {
        return $this->connection->fetchOne(
            'SELECT ID, HASH
            FROM users WHERE LOGIN = ?',
            [$login]
        );
    }

    public function updateHash(int $id, string $hash): bool
    {
        return $this->connection->execute(
                'UPDATE users SET HASH = ? WHERE ID = ?',
                [$hash, $id]
            ) > 0;
    }

    public function findById(int $id): ?User
    {
        $row = $this->connection->fetchOne(
            'SELECT ID, LOGIN, EMAIL, FIRST_NAME, SECOND_NAME, DATE_CREATE
            FROM users WHERE ID = ?',
            [$id]
        );

        if (is_null($row)) {
            return null;
        }

        return User::fromRow($row);
    }

    public function findByLogin(string $login): ?User
    {
        $row = $this->connection->fetchOne(
            'SELECT ID, LOGIN, EMAIL, FIRST_NAME, SECOND_NAME, DATE_CREATE
             FROM users WHERE LOGIN = ?',
            [$login]
        );

        if (is_null($row)) {
            return null;
        }

        return User::fromRow($row);
    }

    public function findByEmail(string $email): ?User
    {
        $row = $this->connection->fetchOne(
            'SELECT ID, LOGIN, EMAIL, FIRST_NAME, SECOND_NAME, DATE_CREATE
             FROM users WHERE EMAIL = ?',
            [$email]
        );

        if (is_null($row)) {
            return null;
        }

        return User::fromRow($row);
    }

    public function existsByLogin(string $login): bool
    {
        return $this->findByLogin($login) !== null;
    }

    public function existsByEmail(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function updateProfile(
        int $id,
        string $login,
        string $email,
        ?string $firstName,
        ?string $secondName,
    ): ?User {
        $this->connection->execute(
            'UPDATE users
         SET LOGIN = ?, EMAIL = ?, FIRST_NAME = ?, SECOND_NAME = ?
         WHERE ID = ?',
            [$login, $email, $firstName, $secondName, $id]
        );

        return $this->findById($id);
    }
}
