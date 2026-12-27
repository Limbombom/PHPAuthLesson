<?php
declare(strict_types=1);

use AskonaLesson\Controllers\AuthController;
use AskonaLesson\Database\Connection;
use AskonaLesson\Env;
use AskonaLesson\Helper\Template;
use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;
use AskonaLesson\Http\Router;
use AskonaLesson\Middleware\CsrfMiddleware;
use AskonaLesson\Middleware\AuthMiddleware;
use AskonaLesson\Middleware\DdosRateLimitMiddleware;
use AskonaLesson\Middleware\HoneypotMiddleware;
use AskonaLesson\Middleware\LoginRateLimitMiddleware;
use AskonaLesson\Repositories\RateLimitRepository;
use AskonaLesson\Repositories\UserRepository;
use AskonaLesson\Security\Csrf;
use AskonaLesson\Services\AuthService;

require_once dirname(__DIR__) . '/init.php';

try {
    $connection = new Connection();
    $userRepository = new UserRepository($connection);
    $authService = new AuthService($userRepository);
    $rateLimitRepository = new RateLimitRepository($connection);

    $template = new Template(TEMPLATES_PATH);
    $authController = new AuthController($template, $authService);

    $router = new Router();

    $ddosMaxRequests = (int) Env::get('RATE_LIMIT_DDOS_LIMIT', '100');
    $ddosIntervalSeconds = (int) Env::get('RATE_LIMIT_DDOS_INTERVAL', '60');
    $loginMaxAttempts = (int) Env::get('RATE_LIMIT_LOGIN_LIMIT', '5');
    $loginIntervalSeconds = (int) Env::get('RATE_LIMIT_LOGIN_INTERVAL', '900');

    if ($ddosMaxRequests < 1 || $ddosIntervalSeconds < 1 || $loginMaxAttempts < 1 || $loginIntervalSeconds < 1) {
        throw new RuntimeException('Rate limit settings must be positive');
    }

    $ddosLimit = new DdosRateLimitMiddleware(
        $rateLimitRepository,
        $ddosMaxRequests,
        $ddosIntervalSeconds,
    );
    $loginLimit = new LoginRateLimitMiddleware(
        $rateLimitRepository,
        $loginMaxAttempts,
        $loginIntervalSeconds,
    );
    $csrfMiddleware = new CsrfMiddleware();
    $authMiddleware = new AuthMiddleware();
    $honeypotMiddleware = new HoneypotMiddleware();

    //HTML routes
    $router->get('/', [$authController, 'accountForm'], [
        $ddosLimit,
    ]);
    $router->get('/register', [$authController, 'registerForm'], [
        $ddosLimit,
    ]);

    //JSON API routes
    $router->get('/api/csrf', function (Request $request): Response {
        return Response::json([
            'data' => ['csrfToken' => Csrf::getToken()],
        ]);
    }, [
        $ddosLimit,
    ]);
    $router->get('/api/me', [$authController, 'meJson'], [
        $ddosLimit,
        $authMiddleware,
    ]);

    $router->post('/api/register', [$authController, 'registerJson'], [
        $ddosLimit,
        $csrfMiddleware,
        $honeypotMiddleware,
    ]);

    $router->post('/api/login', [$authController, 'loginJson'], [
        $ddosLimit,
        $csrfMiddleware,
        $loginLimit,
        $honeypotMiddleware,
    ]);
    $router->post('/api/logout', [$authController, 'logoutJson'], [
        $ddosLimit,
        $csrfMiddleware,
    ]);
    $router->patch('/api/me/password', [$authController, 'changePasswordJson'], [
        $ddosLimit,
        $csrfMiddleware,
        $authMiddleware,
        $honeypotMiddleware,
    ]);
    $router->patch('/api/me', [$authController, 'updateJson'], [
        $ddosLimit,
        $csrfMiddleware,
        $authMiddleware,
        $honeypotMiddleware,
    ]);

    $request = Request::createFromGlobals();

    if ($request->invalidJson) {
        Response::json([
            'error' => [
                'code' => 'invalid_json',
                'message' => 'Invalid JSON',
            ],
        ], 400)->send();

        return;
    }

    $router->route($request)->send();
} catch (Throwable $e) {
    error_log((string) $e);

    Response::json([
        'error' => [
            'code' => 'internal_error',
            'message' => 'Internal server error',
        ],
    ], 500)->send();
}
