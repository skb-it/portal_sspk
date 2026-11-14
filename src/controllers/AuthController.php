<?php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../repository/UserRepository.php';

final class AuthController extends AppController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('login', ['pageTitle' => 'Logowanie']);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = (new \UserRepository())->findByEmail($email);

        if (!$user || $user['password'] !== $password) {
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'error' => 'Nieprawidłowy e-mail lub hasło.',
            ]);
            return;
        }

        $_SESSION['user_email'] = $user['email'];
        header('Location: /dashboard');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: /login');
        exit;
    }
}