<?php
declare(strict_types=1);

namespace AskonaLesson\Http;

use JsonException;

final class Request
{
    private function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array  $query,
        public readonly array  $body,
        public readonly array  $headers,
        public readonly bool   $invalidJson,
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

        $body = [];
        $invalidJson = false;
        $contentType = strtolower($_SERVER['CONTENT_TYPE'] ?? '');

        if (str_contains($contentType, 'application/json')) {
            $content = file_get_contents('php://input');

            if ($content !== false && trim($content) !== '') {
                try {
                    $contentArray = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

                    if (is_array($contentArray)) {
                        $body = $contentArray;
                    } else {
                        $invalidJson = true;
                    }
                } catch (JsonException) {
                    $invalidJson = true;
                }
            }
        } else {
            $body = $_POST;
        }

        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = strtolower(str_replace('_', '-', substr($key, 5)));
                $headers[$name] = (string)$value;
            }
        }

        if (isset($_SERVER['CONTENT_TYPE'])) {
            $headers['content-type'] = (string)$_SERVER['CONTENT_TYPE'];
        }
        if (isset($_SERVER['CONTENT_LENGTH'])) {
            $headers['content-length'] = (string)$_SERVER['CONTENT_LENGTH'];
        }

        return new self($method, $path, $_GET, $body, $headers, $invalidJson);
    }

    public function ip(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function header(string $name, ?string $default = null): ?string
    {
        return $this->headers[strtolower($name)] ?? $default;
    }
}
