<?php
declare(strict_types=1);

namespace AskonaLesson\Validation;

final class UserValidator
{

    public static function validateString(mixed $value, string $label): array
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return [];
        }

        if (!is_string($value)) {
            return ["{$label} is invalid"];
        }

        if (mb_strlen(trim($value), 'UTF-8') > 255) {
            return ["{$label} is too long"];
        }

        return [];
    }

    public static function validateEmail(mixed $email): array
    {
        $errors = [];
        if (!is_string($email) || trim($email) === '') {
            return ['Email is required'];
        }

        if (mb_strlen(trim($email), 'UTF-8') > 255 || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email is invalid';
        }

        return $errors;
    }

    public static function validateLogin(mixed $login): array
    {
        if (!is_string($login) || trim($login) === '') {
            return ['Login is required'];
        }

        $login = mb_strtolower(trim($login), 'UTF-8');
        $length = mb_strlen($login, 'UTF-8');

        if ($length < 3 || $length > 32) {
            return ['Login must be 3-32 characters'];
        }

        if (!preg_match('/^[a-z0-9]+(?:[_-][a-z0-9]+)*$/', $login)) {
            return ["Login may contain only Latin letters, digits, '_' and '-'"];
        }

        return [];
    }

    public static function validatePassword(mixed $password): array
    {
        if (!is_string($password) || $password === '') {
            return ['Password is required'];
        }

        $errors = [];

        if (mb_strlen($password, 'UTF-8') < 8) {
            $errors[] = 'Password must be at least 8 characters';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain an uppercase letter';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain a lowercase letter';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain a digit';
        }
        if (!preg_match('/[^A-Za-z0-9\s]/', $password)) {
            $errors[] = 'Password must contain a special character';
        }

        return $errors;
    }
}