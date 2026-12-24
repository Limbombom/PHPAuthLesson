<?php
declare(strict_types=1);

namespace AskonaLesson\Services;

use AskonaLesson\Dto\User;
use AskonaLesson\Repositories\UserRepository;
use PDOException;

final class AuthService
{
    public function __construct(
        private readonly UserRepository $users,
    ) {}

    public function register(array $input): array
    {
        $login = trim((string) ($input['login'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $firstName = trim((string) ($input['first_name'] ?? ''));
        $secondName = trim((string) ($input['second_name'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        $errors = [];

        if (empty($login)) {
            $errors[] = 'login is required';
        }
        if (empty($email)) {
            $errors[] = 'email is required';
        }
        if (empty($password)) {
            $errors[] = 'password is required';
        }

        if ($errors !== []) {
            return ['user' => null, 'errors' => $errors, 'status' => 422];
        }

        $login = strtolower($login);
        $email = strtolower($email);

        if ($this->users->existsByLogin($login)) {
            $errors[] = "Login {$login} is taken";
        }
        if ($this->users->existsByEmail($email)) {
            $errors[] = "Email {$email} is taken";
        }

        if ($errors !== []) {
            return ['user' => null, 'errors' => $errors, 'status' => 409];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $user = $this->users->create($login, $email, $hash, $firstName, $secondName);

        return ['user' => $user, 'errors' => [], 'status' => 201];
    }

}