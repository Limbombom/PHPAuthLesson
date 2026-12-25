<?php
declare(strict_types=1);

namespace AskonaLesson\Services;

use AskonaLesson\Dto\User;
use AskonaLesson\Repositories\UserRepository;
use AskonaLesson\Validation\UserValidator;

final class AuthService
{
    public function __construct(
        private readonly UserRepository $users,
    ){}

    public function getUserById(int $id): ?User
    {
        return $this->users->findById($id);
    }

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

    /**
     * @return array{errors: list<string>, status: int}
     */
    public function changePassword(int $userId, mixed $currentPassword, mixed $newPassword): array
    {
        if (!is_string($currentPassword) || $currentPassword === '') {
            return ['errors' => ['Current password is required'], 'status' => 422];
        }

        if (!is_string($newPassword) || $newPassword === '') {
            return ['errors' => ['New password is required'], 'status' => 422];
        }

        $passwordErrors = UserValidator::validatePassword($newPassword);

        if ($passwordErrors !== []) {
            return ['errors' => $passwordErrors, 'status' => 422];
        }

        $user = $this->users->getHashById($userId);

        if ($user['HASH'] === null) {
            return ['errors' => ['Unauthorized'], 'status' => 401];
        }

        if (!password_verify($currentPassword, $user['HASH'])) {
            return ['errors' => ['Current password is incorrect'], 'status' => 422];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

        if (!$this->users->updateHash($userId, $newHash)) {
            return ['errors' => ['Password not changed'], 'status' => 500];
        }

        return ['errors' => [], 'status' => 200];
    }

    public function authorize(mixed $login, mixed $password): array
    {
        if (!is_string($login) || trim($login) === '') {
            return [
                'user' => null,
                'errors' => ['Login is required'],
                'status' => 422,
            ];
        }

        if (!is_string($password) || trim($password) === '') {
            return [
                'user' => null,
                'errors' => ['Password is required'],
                'status' => 422,
            ];
        }

        $login = mb_strtolower(trim($login), 'UTF-8');
        $auth = $this->users->getHashByLogin($login);

        if ($auth === null || !password_verify($password, $auth['HASH'])) {
            return ['user' => null, 'errors' => ['Invalid login or password'], 'status' => 401];
        }

        $user = $this->getUserById((int)$auth['ID']);

        return ['user' => $user, 'errors' => [], 'status' => $user ? 200 : 401];
    }

}
