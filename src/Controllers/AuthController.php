<?php
declare(strict_types=1);

namespace AskonaLesson\Controllers;

use AskonaLesson\Helper\Template,
    AskonaLesson\Http\Request,
    AskonaLesson\Http\Response,
    AskonaLesson\Security\Csrf,
    AskonaLesson\Services\AuthService;


final class AuthController
{
    public function __construct(
        private readonly Template    $template,
        private readonly AuthService $authService,
    ) {}

    public function registerForm(Request $request): Response
    {
        return Response::html(
            $this->template->render('register', [
                'csrfToken' => Csrf::getToken(),
            ])
        );
    }

    public function accountForm(Request $request): Response
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $user = $userId > 0 ? $this->authService->getUserById($userId) : null;

        if ($userId > 0 && $user === null) {
            unset($_SESSION['user_id']);
        }

        $csrfToken = Csrf::getToken();

        if ($user === null) {
            return Response::html(
                $this->template->render('login', [
                    'csrfToken' => $csrfToken,
                ])
            );
        }

        return Response::html(
            $this->template->render('profile', [
                'csrfToken' => $csrfToken,
                'user' => $user->toArray(),
            ])
        );
    }

    public function registerJson(Request $request): Response
    {

        $result = $this->authService->register($this->registrationInput($request));

        if ($result['user'] === null) {
            $isConflict = $result['status'] === 409;

            return Response::json([
                'error' => [
                    'code' => $isConflict ? 'conflict' : 'validation_failed',
                    'message' => $isConflict ? 'User already exists' : 'Validation failed',
                    'errors' => $result['errors'],
                ],
            ], $result['status']);
        }

        $_SESSION['user_id'] = $result['user']->id;

        return Response::json([
            'data' => ['user' => $result['user']->toArray()],
        ], 201);
    }

    public function loginJson(Request $request): Response
    {

        $result = $this->authService->authorize(
            $request->input('login'),
            $request->input('password')
        );

        if ($result['user'] === null) {
            $isInvalidCredentials = $result['status'] === 401;

            return Response::json([
                'error' => [
                    'code' => $isInvalidCredentials ? 'invalid_credentials' : 'validation_failed',
                    'message' => $isInvalidCredentials ? 'Invalid login or password' : 'Validation failed',
                    'errors' => $result['errors'],
                ],
            ], $result['status']);
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $result['user']->id;

        return Response::json([
            'data' => ['user' => $result['user']->toArray()],
        ], 200);
    }

    public function meJson(Request $request): Response
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $user = $this->authService->getUserById($userId);

        if ($user === null) {
            unset($_SESSION['user_id']);

            return Response::json([
                'error' => ['code' => 'unauthorized', 'message' => 'Unauthorized'],
            ], 401);
        }

        return Response::json([
            'data' => ['user' => $user->toArray()],
        ], 200);
    }

    public function logoutJson(Request $request): Response
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        return Response::json(['data' => ['message' => 'Logged out']], 200);
    }

    public function changePasswordJson(Request $request): Response
    {
        $result = $this->authService->changePassword(
            (int)($_SESSION['user_id'] ?? 0),
            $request->input('current_password'),
            $request->input('new_password')
        );

        if ($result['status'] !== 200) {
            $isUnauthorized = $result['status'] === 401;

            return Response::json([
                'error' => [
                    'code' => $isUnauthorized ? 'unauthorized' : 'validation_failed',
                    'message' => $isUnauthorized ? 'Unauthorized' : 'Validation failed',
                    'errors' => $result['errors'],
                ],
            ], $result['status']);
        }

        session_regenerate_id(true);

        return Response::json([
            'data' => ['message' => 'Password changed'],
        ], 200);
    }

    public function updateJson(Request $request): Response
    {
        $result = $this->authService->updateProfile(
            (int) ($_SESSION['user_id'] ?? 0),
            $request->body
        );

        if ($result['user'] === null) {
            $status = $result['status'];

            $code = match ($status) {
                409 => 'conflict',
                401 => 'unauthorized',
                default => 'validation_failed',
            };

            $message = match ($status) {
                409 => 'Login or email is already taken',
                401 => 'Unauthorized',
                default => 'Validation failed',
            };

            return Response::json([
                'error' => [
                    'code' => $code,
                    'message' => $message,
                    'errors' => $result['errors'],
                ],
            ], $status);
        }

        return Response::json([
            'data' => ['user' => $result['user']->toArray()],
        ], 200);
    }

    private function registrationInput(Request $request): array
    {
        return [
            'login' => $request->input('login'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'first_name' => $request->input('first_name'),
            'second_name' => $request->input('second_name'),
        ];
    }
}