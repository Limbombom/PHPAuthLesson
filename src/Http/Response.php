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

        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        echo $this->body;
    }
}
