<?php
declare(strict_types=1);

namespace AskonaLesson\Http;

use JsonException;

final class Router
{
    /**
     * @var array<string, array<string, callable(Request): Response>>
     */
    private array $routes = [];

    public function get(string $path, callable $callback): void
    {
        $this->add('GET', $path, $callback);
    }

    public function post(string $path, callable $callback): void
    {
        $this->add('POST', $path, $callback);
    }

    public function patch(string $path, callable $callback): void
    {
        $this->add('PATCH', $path, $callback);
    }

    public function add(string $method, string $path, callable $callback): void
    {
        $this->routes[$method][$path] = $callback;
    }

    /**
     * @throws JsonException
     */
    public function route(Request $request): Response
    {
        $handler = $this->routes[$request->method][$request->path] ?? null;

        if ($handler !== null) {
            return $handler($request);
        }

        $allowed = [];
        foreach ($this->routes as $method => $paths) {
            if (isset($paths[$request->path])) {
                $allowed[] = $method;
            }
        }

        if ($allowed !== []) {
            return Response::json(
                [
                    'error' => [
                        'code' => 'method_not_allowed',
                        'message' => 'Method not allowed'
                    ]
                ],
                405,
                [
                    'Allow' => implode(', ', $allowed)
                ]
            );
        }

        return Response::json(
            [
                'error' => [
                    'code' => 'not_found',
                    'message' => 'Not found'
                ]
            ],
            404
        );

    }
}