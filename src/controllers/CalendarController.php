<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\EventRepository;
use DateTimeImmutable;
use DateTimeZone;

final class CalendarController extends AppController
{
    public function __construct(
        private EventRepository $eventRepository
    )
    {}
    
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])){
            header('Location: /login');
            exit;
        }

        $today = new DateTimeImmutable('today', new DateTimeZone('Europe/Warsaw'));
        $month = $_GET['month'] ?? '';
        if (!is_string($month) || !preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $month)) {
            $month = $today->format('Y-m');
        }

        $first = new DateTimeImmutable($month . '-01', $today->getTimezone());
        $start = $first->modify('monday this week');
        $end = $first->modify('last day of this month')->modify('next monday');
        $events = $this->eventRepository->findInRange($start, $end);

        // Zdarzenia wielodniowe pokazujemy w każdym zajętym dniu, do godziny zakończenia.
        $days = [];
        for ($day = $start; $day < $end; $day = $day->modify('+1 day')) {
            $date = $day->format('Y-m-d');
            $days[$date] = ['day' => $day, 'events' => []];
            foreach ($events as $event) {
                if ($event->getStartsAt()->format('Y-m-d') <= $date
                    && $event->getEndsAt()->format('Y-m-d H:i:s') > $date . ' 00:00:00') {
                    $days[$date]['events'][] = $event;
                }
            }
        }

        $this->render('calendar', [
            'pageTitle' => 'Kalendarz',
            'pageCss' => 'calendar.css',
            'pageJs' => 'calendar.js',
            'days' => $days,
            'first' => $first,
            'today' => $today->format('Y-m-d'),
        ]);
    }
}
