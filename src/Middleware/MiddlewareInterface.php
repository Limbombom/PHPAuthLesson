<?php
declare(strict_types=1);

namespace AskonaLesson\Middleware;

use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;

interface MiddlewareInterface
{
    public function handle(Request $request): ?Response;
}
