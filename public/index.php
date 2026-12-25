<?php
declare(strict_types=1);

use AskonaLesson\Controllers\AuthController;
use AskonaLesson\Database\Connection;
use AskonaLesson\Helper\Template;
use AskonaLesson\Http\Request;
use AskonaLesson\Http\Response;
use AskonaLesson\Http\Router;
use AskonaLesson\Middleware\CsrfMiddleware;
use AskonaLesson\Repositories\UserRepository;
use AskonaLesson\Security\Csrf;
use AskonaLesson\Services\AuthService;

require_once dirname(__DIR__) . '/init.php';

$connection = new Connection();
$userRepository = new UserRepository($connection);
$authService = new AuthService($userRepository);

$template = new Template(TEMPLATES_PATH);
$authController = new AuthController($template, $authService);

$router = new Router();

//HTML routes
$router->get('/register', [$authController, 'registerForm']);
$router->post('/register', [$authController, 'registerAction']);

//JSON API routes
$csrfMiddleware = new CsrfMiddleware();

$router->post('/api/register', [$authController, 'registerJson'], [
    $csrfMiddleware,
]);

$router->post('/api/login', [$authController, 'loginJson'], [
    $csrfMiddleware,
]);

$router->get('/api/csrf', function (Request $request): Response {
    return Response::json([
        'data' => ['csrfToken' => Csrf::getToken()],
    ]);
});

$request = Request::createFromGlobals();
$router->route($request)->send();

