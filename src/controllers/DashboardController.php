<?php

declare(strict_types=1);

namespace App\Controllers;

final class DashboardController extends AppController
{
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $this->render('dashboard', [
            'pageTitle' => 'Dashboard',
            'pageCss' => 'dashboard.css',
            'pageJs' => 'dashboard.js',
        ]);
    }
}