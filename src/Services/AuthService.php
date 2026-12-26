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
        $firstName = $this->normalizeString($input['first_name'] ?? null);
        $secondName = $this->normalizeString($input['second_name'] ?? null);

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

    public function updateProfile(int $userId, array $input): array
    {
        $hasField = array_key_exists('login', $input)
            || array_key_exists('email', $input)
            || array_key_exists('first_name', $input)
            || array_key_exists('second_name', $input);

        if (!$hasField) {
            return ['user' => null, 'errors' => ['No fields to update'], 'status' => 422];
        }

        $errors = [];

        if (array_key_exists('login', $input)) {
            $errors = array_merge($errors, UserValidator::validateLogin($input['login']));
        }
        if (array_key_exists('email', $input)) {
            $errors = array_merge($errors, UserValidator::validateEmail($input['email']));
        }
        if (array_key_exists('first_name', $input)) {
            $errors = array_merge($errors, UserValidator::validateString($input['first_name'], 'First name'));
        }
        if (array_key_exists('second_name', $input)) {
            $errors = array_merge($errors, UserValidator::validateString($input['second_name'], 'Second name'));
        }

        if ($errors !== []) {
            return ['user' => null, 'errors' => $errors, 'status' => 422];
        }

        $current = $this->getUserById($userId);

        if ($current === null) {
            return ['user' => null, 'errors' => ['Unauthorized'], 'status' => 401];
        }

        $login = array_key_exists('login', $input)
            ? mb_strtolower($this->normalizeString($input['login']) ?? '')
            : $current->login;

        $email = array_key_exists('email', $input)
            ? strtolower($this->normalizeString($input['email']) ?? '')
            : $current->email;

        $firstName = array_key_exists('first_name', $input)
            ? $this->normalizeString($input['first_name'])
            : $current->firstName;

        $secondName = array_key_exists('second_name', $input)
            ? $this->normalizeString($input['second_name'])
            : $current->secondName;

        $conflicts = [];

        $existingLogin = $this->users->findByLogin($login);
        if ($existingLogin !== null && $existingLogin->id !== $userId) {
            $conflicts[] = 'Login is already taken';
        }

        $existingEmail = $this->users->findByEmail($email);
        if ($existingEmail !== null && $existingEmail->id !== $userId) {
            $conflicts[] = 'Email is already registered';
        }

        if ($conflicts !== []) {
            return ['user' => null, 'errors' => $conflicts, 'status' => 409];
        }

        $user = $this->users->updateProfile($userId, $login, $email, $firstName, $secondName);

        if ($user === null) {
            return ['user' => null, 'errors' => ['Unauthorized'], 'status' => 401];
        }

        return ['user' => $user, 'errors' => [], 'status' => 200];
    }

    private function normalizeString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
