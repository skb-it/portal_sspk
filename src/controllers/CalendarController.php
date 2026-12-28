<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Model\Event;
use App\Model\User;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use DateTimeZone;

final class CalendarController extends AppController
{
    private const CATEGORIES = ['Spotkanie', 'Posiedzenie', 'Szkolenie'];

    public function __construct(
        private EventRepository $eventRepository,
        private UserRepository $userRepository,
    ) {}

    private function currentUser(): User
    {
        // Po zmianie roli otwarta sesja nie może zachować prawa do zapisu.
        $user = isset($_SESSION['user_id'])
            ? $this->userRepository->findById($_SESSION['user_id'])
            : null;
        if ($user === null) {
            unset($_SESSION['user_id'], $_SESSION['user_permission'], $_SESSION['user_email'], $_SESSION['is_chairperson']);
            header('Location: /login');
            exit;
        }
        $_SESSION['user_permission'] = $user->getPermission();
        $_SESSION['is_chairperson'] = $user->isChairperson();
        return $user;
    }

    private function validToken(): bool
    {
        $token = $_POST['csrf_token'] ?? null;
        return is_string($token) && isset($_SESSION['calendar_csrf'])
            && hash_equals($_SESSION['calendar_csrf'], $token);
    }

    public function index(): void
    {
        $user = $this->currentUser();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->renderCalendar($user);
            return;
        }
        if (!$user->isChairperson()) {
            http_response_code(403);
            $this->renderCalendar($user, error: 'Tylko przewodniczący mogą dodawać wydarzenia.');
            return;
        }

        $form = [];
        foreach (['title', 'location', 'category', 'starts_at', 'ends_at'] as $field) {
            $form[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
        }

        if (!$this->validToken()) {
            http_response_code(403);
            $this->renderCalendar($user, $form, 'Formularz wygasł. Sprawdź dane i spróbuj ponownie.');
            return;
        }

        $zone = new DateTimeZone('Europe/Warsaw');
        $start = $this->parseDate($form['starts_at'], $zone);
        $end = $this->parseDate($form['ends_at'], $zone);
        $error = $this->validateEvent($form, $start, $end);
        if ($error !== null) {
            http_response_code(422);
            $this->renderCalendar($user, $form, $error);
            return;
        }

        $this->eventRepository->add(new Event(
            null, $form['title'], $form['location'], $form['category'], $start, $end, $user->getId()
        ));
        $_SESSION['calendar_notice'] = 'Dodano wydarzenie.';
        header('Location: /calendar?month=' . $start->format('Y-m'), true, 303);
    }

    public function delete(int $id): void
    {
        $user = $this->currentUser();
        if (!$this->validToken()) {
            http_response_code(403);
            $this->renderCalendar($user, error: 'Formularz wygasł. Otwórz wydarzenie ponownie.');
            return;
        }

        if (!$this->eventRepository->deleteForUser($id, $user->getId())) {
            http_response_code(403);
            $this->renderCalendar($user, error: 'Wydarzenie już nie istnieje lub nie masz uprawnień do jego usunięcia.');
            return;
        }

        $_SESSION['calendar_notice'] = 'Usunięto wydarzenie.';
        $month = $this->requestedMonth();
        header('Location: /calendar' . ($month ? '?month=' . $month : ''), true, 303);
    }

    private function requestedMonth(): ?string
    {
        $month = $_GET['month'] ?? '';
        return is_string($month) && preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $month) ? $month : null;
    }

    private function renderCalendar(User $user, array $form = [], ?string $error = null): void
    {
        $notice = $_SESSION['calendar_notice'] ?? null;
        unset($_SESSION['calendar_notice']);
        $today = new DateTimeImmutable('today', new DateTimeZone('Europe/Warsaw'));
        $month = $this->requestedMonth() ?? $today->format('Y-m');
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
            'pageCss' => 'calendar.css?v=' . filemtime(__DIR__ . '/../../public/css/calendar.css'),
            'pageJs' => 'calendar.js?v=' . filemtime(__DIR__ . '/../../public/js/calendar.js'),
            'days' => $days,
            'first' => $first,
            'today' => $today->format('Y-m-d'),
            'categories' => self::CATEGORIES,
            'user' => $user,
            'canCreate' => $user->isChairperson(),
            'csrfToken' => $_SESSION['calendar_csrf'] ??= bin2hex(random_bytes(32)),
            'form' => $form,
            'error' => $error,
            'notice' => $notice,
        ]);
    }

    private function validateEvent(array $form, ?DateTimeImmutable $start, ?DateTimeImmutable $end): ?string
    {
        if (!preg_match('/\A(?=.*\S)[^\x00\r\n]{1,150}\z/u', $form['title'])) {
            return 'Podaj tytuł wydarzenia (do 150 znaków).';
        }
        if (!preg_match('/\A[^\x00\r\n]{0,150}\z/u', $form['location'])) {
            return 'Miejsce może mieć maksymalnie 150 znaków.';
        }
        if (!in_array($form['category'], self::CATEGORIES, true)) {
            return 'Wybierz kategorię z listy.';
        }

        if (!$start || !$end) {
            return 'Podaj poprawne daty i godziny rozpoczęcia oraz zakończenia.';
        }
        if ($end <= $start) {
            return 'Zakończenie musi być późniejsze niż rozpoczęcie.';
        }

        return null;
    }

    private function parseDate(string $value, DateTimeZone $zone): ?DateTimeImmutable
    {
        if (!preg_match('/^[1-9]\d{3}-\d{2}-\d{2}T\d{2}:\d{2}$/D', $value)) {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value, $zone);
        return $date && $date->format('Y-m-d\TH:i') === $value ? $date : null;
    }
}
