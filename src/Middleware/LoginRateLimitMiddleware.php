<?php
declare(strict_types=1);

namespace AskonaLesson\Middleware;

use AskonaLesson\Http\Request;

final class LoginRateLimitMiddleware extends AbstractRateLimitMiddleware
{
    protected function key(Request $request): string
    {
        $login = $request->input('login');
        $login = is_string($login) ? mb_strtolower(trim($login)) : '';

        return 'login:' . $request->ip() . ':' . $login;
    }
}
