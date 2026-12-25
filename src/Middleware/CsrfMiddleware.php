<?php
declare(strict_types=1);

namespace AskonaLesson\Middleware;

use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;
use AskonaLesson\Security\Csrf;

final class CsrfMiddleware implements MiddlewareInterface
{
    public function handle(Request $request): ?Response
    {
        $token = $request->header('x-csrf-token') ?? $request->input('csrf_token');

        if (Csrf::validate($token)) {
            return null;
        }

        return Response::json([
            'error' => ['code' => 'csrf_failed', 'message' => 'Invalid CSRF token'],
        ], 403);

    }
}
