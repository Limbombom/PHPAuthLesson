<?php
declare(strict_types=1);

namespace AskonaLesson\Middleware;

use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;

final class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request): ?Response
    {
        if (!empty($_SESSION['user_id'])) {
            return null;
        }

        return Response::json([
            'error' => ['code' => 'unauthorized', 'message' => 'Unauthorized'],
        ], 401);
    }
}
