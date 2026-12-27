<?php
declare(strict_types=1);

namespace AskonaLesson;

final class Env
{
    /**
     * @var array<string, string>
     */
    private static array $values = [];

    public static function load(): void
    {
        $path = dirname(__DIR__) . '/.env';

        if (!is_file($path)) {
            throw new \RuntimeException("cannot such .env");
        }

        $file = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($file === false) {
            throw new \RuntimeException("Cannot read .env");
        }

        foreach ($file as $field) {
            $field = trim($field);

            if ($field === '' || str_starts_with($field, '#')) {
                continue;
            }

            if (!str_contains($field, '=')) {
                continue;
            }

            $key = trim(explode('=', $field, 2)[0]);
            if ($key === '') {
                continue;
            }

            self::$values[$key] = trim(explode('=', $field, 2)[1]);
        }
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, self::$values)) {
            return self::$values[$key];
        }

        return $default;
    }
}
