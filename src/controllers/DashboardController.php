<?php

declare(strict_types=1);

namespace App\Controllers;

final class DashboardController extends AppController
{
    public function index(): void
    {
        $this->render('dashboard', [
            'pageTitle' => 'Panel użytkownika',
        ]);
    }
}
