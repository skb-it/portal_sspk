<?php

declare(strict_types=1);

namespace App\Controllers;

final class DefaultController extends AppController
{
    public function index(): void
    {
        $this->render('login', [
            'pageTitle' => 'Portal Samorządowca',
        ]);
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => 'Nie znaleziono strony',
        ]);
    }
}