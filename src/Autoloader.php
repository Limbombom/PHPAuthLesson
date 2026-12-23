<?php
declare(strict_types=1);

namespace AskonaLesson;

final class Autoloader
{
    private const NAMESPACE = 'AskonaLesson\\';

    public static function register(): void
    {
        spl_autoload_register(static function (string $class): void {
            if (!str_starts_with($class, self::NAMESPACE)) {
                return;
            }

            $relative = substr($class, strlen(self::NAMESPACE));

            $file = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}
