<?php
declare(strict_types=1);

namespace AskonaLesson\Http;

final class Response
{
    private function __construct(
        private readonly string $body,
        private readonly int    $status,
        private readonly array  $headers,
    ){}

    public static function json(mixed $data, int $status = 200, array $headers = []): self
    {
        $body = json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );

        return new self(
            $body,
            $status,
            [
                ...$headers,
                'Content-Type' => 'application/json; charset=utf-8',
            ],
        );
    }

    public static function html(string $html, int $status = 200, array $headers = []): self
    {
        return new self(
            $html,
            $status,
            [
                ...$headers,
                'Content-Type' => 'text/html; charset=utf-8',
            ],
        );
    }

    public function send(): void
    {
        http_response_code($this->status);

        $defaultHeaders = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Content-Security-Policy' => "default-src 'self'; script-src 'self'; style-src 'self'; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'",
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
            'Cache-Control' => 'no-store',
        ];

        foreach ([...$defaultHeaders, ...$this->headers] as $name => $value) {
            header("$name: $value");
        }

        echo $this->body;
    }
}
