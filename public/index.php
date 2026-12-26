<?php
declare(strict_types=1);

use AskonaLesson\Controllers\AuthController;
use AskonaLesson\Database\Connection;
use AskonaLesson\Helper\Template;
use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;
use AskonaLesson\Http\Router;
use AskonaLesson\Middleware\CsrfMiddleware;
use AskonaLesson\Middleware\AuthMiddleware;
use AskonaLesson\Repositories\UserRepository;
use AskonaLesson\Security\Csrf;
use AskonaLesson\Services\AuthService;

require_once dirname(__DIR__) . '/init.php';

try {
    $connection = new Connection();
    $userRepository = new UserRepository($connection);
    $authService = new AuthService($userRepository);

    $template = new Template(TEMPLATES_PATH);
    $authController = new AuthController($template, $authService);

    $router = new Router();

    //HTML routes
    $router->get('/register', [$authController, 'registerForm']);

    //JSON API routes
    $csrfMiddleware = new CsrfMiddleware();
    $authMiddleware = new AuthMiddleware();

    $router->get('/api/csrf', function (Request $request): Response {
        return Response::json([
            'data' => ['csrfToken' => Csrf::getToken()],
        ]);
    });
    $router->get('/api/me', [$authController, 'meJson'], [
        $authMiddleware,
    ]);

    $router->post('/api/register', [$authController, 'registerJson'], [
        $csrfMiddleware,
    ]);

    $router->post('/api/login', [$authController, 'loginJson'], [
        $csrfMiddleware,
    ]);
    $router->post('/api/logout', [$authController, 'logoutJson'], [
        $csrfMiddleware,
    ]);
    $router->patch('/api/me/password', [$authController, 'changePasswordJson'], [
        $csrfMiddleware,
        $authMiddleware,
    ]);
    $router->patch('/api/me', [$authController, 'updateJson'], [
        $csrfMiddleware,
        $authMiddleware,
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
