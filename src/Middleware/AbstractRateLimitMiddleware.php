<?php
declare(strict_types=1);

namespace AskonaLesson\Middleware;

use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;
use AskonaLesson\Repositories\RateLimitRepository;

abstract class AbstractRateLimitMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly RateLimitRepository $rateLimits,
        private readonly int $limit,
        private readonly int $intervalSeconds,
    ) {}

    final public function handle(Request $request): ?Response
    {
        $state = $this->rateLimits->hit($this->key($request), $this->intervalSeconds);

        if ($state['counter'] > $this->limit) {
            return Response::json(
                [
                    'error' => [
                        'code' => 'too_many_requests',
                        'message' => 'Too many requests',
                    ],
                ],
                429,
                ['Retry-After' => (string) $state['retryAfter']],
            );
        }

        return null;
    }

    abstract protected function key(Request $request): string;
}
