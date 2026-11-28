<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\AuthService;
use InvalidArgumentException;

class AuthController extends BaseController
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function showLogin(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/');
        }

        $this->render('auth/login', [
            'pageTitle' => 'Вхід у систему — TaskFlow',
            'error'     => null,
        ]);
    }

    public function login(): void
    {
        $this->validateCsrf();

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        try {
            $user = $this->authService->authenticate($username, $password);

            // КРИТИЧНО: Регенерація ідентифікатора сесії для захисту від Session Fixation
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->username;

            $this->redirect('/');
        } catch (InvalidArgumentException $e) {
            $this->render('auth/login', [
                'pageTitle'   => 'Вхід у систему — TaskFlow',
                'error'       => $e->getMessage(),
                'oldUsername' => $username,
            ]);
        }
    }

    public function logout(): void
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
        $this->redirect('/login');
    }
}