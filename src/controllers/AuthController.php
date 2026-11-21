<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\UserRepository;

final class AuthController extends AppController
{
    public function __construct(
        private UserRepository $userRepository
    ) {
    }

    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('login', ['pageTitle' => 'Logowanie']);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userRepository->findByEmail($email);

        if (!$user || !password_verify($password, $user->getPasswordHash())) {
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'error' => 'Nieprawidłowy e-mail lub hasło.',
            ]);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_email'] = $user->getEmail();
        $_SESSION['user_permission'] = $user->getPermission();

        header('Location: /dashboard');
        exit;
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
                $params['httponly'],
            );
        }

        session_destroy();
        header('Location: /login');
        exit;
    }
}