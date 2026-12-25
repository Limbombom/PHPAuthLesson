<?php
declare(strict_types=1);

namespace AskonaLesson\Services;

use AskonaLesson\Repositories\UserRepository;
use AskonaLesson\Validation\UserValidator;

final class AuthService
{
    public function __construct(
        private readonly UserRepository $users,
    ){}

    public function register(array $input): array
    {

        $errors = [
            ...UserValidator::validateLogin($input['login'] ?? null),
            ...UserValidator::validateEmail($input['email'] ?? null),
            ...UserValidator::validateString($input['first_name'] ?? null, 'First name'),
            ...UserValidator::validateString($input['second_name'] ?? null, 'Second name'),
            ...UserValidator::validatePassword($input['password'] ?? null),
        ];

        if ($errors !== []) {
            return ['user' => null, 'errors' => $errors, 'status' => 422];
        }

        $login = strtolower(trim((string)($input['login'] ?? '')));
        $email = strtolower(trim((string)($input['email'] ?? '')));
        $firstName = trim((string)($input['first_name'] ?? ''));
        $secondName = trim((string)($input['second_name'] ?? ''));

        if ($this->users->existsByLogin($login)) {
            $errors[] = "Login {$login} is taken";
        }
        if ($this->users->existsByEmail($email)) {
            $errors[] = "Email {$email} is taken";
        }

        if ($errors !== []) {
            return ['user' => null, 'errors' => $errors, 'status' => 409];
        }


        $password = (string)($input['password'] ?? '');
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $user = $this->users->create($login, $email, $hash, $firstName, $secondName);

        return ['user' => $user, 'errors' => [], 'status' => 201];
    }

}
