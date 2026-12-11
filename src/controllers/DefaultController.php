<?php

declare(strict_types=1);

namespace App\Controllers;

final class DefaultController extends AppController
{
    public function index(): void
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }

        header('Location: /login');
        exit;
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => 'Nie znaleziono strony',
        ], null);
    }
}