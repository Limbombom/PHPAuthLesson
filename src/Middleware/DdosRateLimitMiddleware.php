<?php
declare(strict_types=1);

namespace AskonaLesson\Middleware;

use AskonaLesson\Http\Request;

final class DdosRateLimitMiddleware extends AbstractRateLimitMiddleware
{
    protected function key(Request $request): string
    {
        return 'ddos:' . $request->ip();
    }
}
