<?php
declare(strict_types=1);

namespace AskonaLesson\Http;

use AskonaLesson\Middleware\MiddlewareInterface;
use JsonException;

final class Router
{
    /**
     * @var array<string, array<string, array{
     *     handler: callable(Request): Response,
     *     middleware: list<MiddlewareInterface>
     * }>>
     */
    private array $routes = [];

    /**
     * @param list<MiddlewareInterface> $middleware
     */
    public function get(string $path, callable $callback, array $middleware = []): void
    {
        $this->add('GET', $path, $callback, $middleware);
    }

    /**
     * @param list<MiddlewareInterface> $middleware
     */
    public function post(string $path, callable $callback, array $middleware = []): void
    {
        $this->add('POST', $path, $callback, $middleware);
    }

    /**
     * @param list<MiddlewareInterface> $middleware
     */
    public function patch(string $path, callable $callback, array $middleware = []): void
    {
        $this->add('PATCH', $path, $callback, $middleware);
    }

    /**
     * @param list<MiddlewareInterface> $middleware
     */
    public function add(string $method, string $path, callable $callback, array $middleware = []): void
    {
        $this->routes[$method][$path] = [
            'handler' => $callback,
            'middleware' => $middleware,
        ];
    }

    /**
     * @throws JsonException
     */
    public function route(Request $request): Response
    {
        $route = $this->routes[$request->method][$request->path] ?? null;

        if ($route !== null) {
            return $this->run($route['handler'], $route['middleware'], $request);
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

    /**
     * @param callable(Request): Response $handler
     * @param list<MiddlewareInterface> $middleware
     */
    private function run(callable $handler, array $middleware, Request $request): Response
    {
        foreach ($middleware as $item) {
            $response = $item->handle($request);

            if ($response !== null) {
                return $response;
            }
        }

        return $handler($request);
    }
}