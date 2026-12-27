<?php
declare(strict_types=1);

namespace AskonaLesson\Middleware;

use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;

final class HoneypotMiddleware implements MiddlewareInterface
{
    public function handle(Request $request): ?Response
    {
        $website = $request->body['website'] ?? null;

        if ($website === null) {
            return null;
        }

        if (is_string($website) && trim($website) === '') {
            return null;
        }

        error_log(
            'Honeypot triggered: ' . $request->path() . ' from ' . $request->ip()
        );

        return Response::json([
            'error' => [
                'code' => 'validation_failed',
                'message' => 'Validation failed',
                'errors' => ['Form submission rejected'],
            ],
        ], 422);
    }
}