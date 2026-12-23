<?php
declare(strict_types=1);

namespace AskonaLesson\Http;

final class Request
{
    private function __construct(
        public readonly string $method,
        public readonly string $path,
    ){}

    public static function createFromGlobals(): self
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? '');
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: "/";

        $scriptFile = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $base = rtrim($scriptFile, '/');

        if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) {
            $path = substr($path, strlen($base));
        }

        $path = '/' . trim($path, '/');

        return new self($method, $path);
    }
}
