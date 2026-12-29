<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\EventRepository;
use App\Repository\VotingRepository;

final class DashboardController extends AppController
{
    public function __construct(
        private EventRepository $eventRepository,
        private VotingRepository $voting,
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
            'events' => $events,
            'activePoll' => $this->voting->current($_SESSION['user_id']),
            'votingToken' => $_SESSION['voting_csrf'] ??= bin2hex(random_bytes(32)),
        ]);
    }
}
