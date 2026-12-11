<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\EventRepository;

final class DashboardController extends AppController
{
    public function __construct(
        private EventRepository $eventRepository
    ) {}

    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $events = $this->eventRepository->findUpcoming(3);

        $this->render('dashboard', [
            'pageTitle' => 'Dashboard',
            'pageCss' => 'dashboard.css',
            'pageJs' => 'dashboard.js',
            'events' => $events
        ]);
    }
}