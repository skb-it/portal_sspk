<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Model\User;
use App\Repository\ReservationRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use DateTimeZone;

final class ReservationController extends AppController
{
    public function __construct(
        private ReservationRepository $reservations,
        private UserRepository $users,
    ) {}

    private function currentUser(): User
    {
        $user = isset($_SESSION['user_id']) ? $this->users->findById($_SESSION['user_id']) : null;
        if (!$user) {
            $_SESSION = [];
            header('Location: /login');
            exit;
        }
        return $user;
    }

    private function validToken(): bool
    {
        $token = $_POST['csrf_token'] ?? null;
        return is_string($token) && isset($_SESSION['reservation_csrf'])
            && hash_equals($_SESSION['reservation_csrf'], $token);
    }

    private function selectedDay(DateTimeImmutable $now): DateTimeImmutable
    {
        $value = $_GET['week'] ?? '';
        if (is_string($value) && preg_match('/^[1-9]\d{3}-\d{2}-\d{2}$/D', $value)) {
            $day = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $now->getTimezone());
            if ($day && $day->format('Y-m-d') === $value) {
                return $day;
            }
        }
        return $now->setTime(0, 0);
    }

    public function index(): void
    {
        $user = $this->currentUser();
        $now = new DateTimeImmutable('now', new DateTimeZone('Europe/Warsaw'));
        $selected = $this->selectedDay($now);
        $monday = $selected->modify('monday this week');
        $rooms = $this->reservations->rooms();
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $monday->modify("+$i days");
            $days[$day->format('Y-m-d')] = $day;
        }
        $times = [];
        for ($minute = 8 * 60; $minute <= 20 * 60; $minute += 30) {
            $times[] = sprintf('%02d:%02d', intdiv($minute, 60), $minute % 60);
        }

        $form = [];
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (['day', 'start', 'end', 'room', 'people', 'purpose', 'notes'] as $name) {
                $form[$name] = is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
            }
            if (!$this->validToken()) {
                http_response_code(403);
                $error = 'Formularz wygasł. Sprawdź dane i spróbuj ponownie.';
            } elseif ($error = $this->validate($form, $days, $times, $rooms, $now)) {
                http_response_code(422);
            } elseif (!$this->reservations->reserve($user->getId(), $form)) {
                http_response_code(409);
                $error = 'Sala jest już zajęta. Wybierz inną salę lub zmień godziny.';
            } else {
                $_SESSION['reservation_notice'] = 'Zarezerwowano salę.';
                header('Location: /reservations?week=' . $form['day'], true, 303);
                return;
            }
        }

        $bookings = [];
        foreach ($this->reservations->forWeek($monday) as $booking) {
            $bookings[$booking['day']][] = $booking;
        }
        $this->render('reservations', [
            'pageTitle' => 'Rezerwacje sal',
            'pageCss' => 'reservations.css?v=' . filemtime(__DIR__ . '/../../public/css/reservations.css'),
            'pageJs' => 'reservations.js?v=' . filemtime(__DIR__ . '/../../public/js/reservations.js'),
            'user' => $user,
            'now' => $now,
            'selected' => $selected,
            'monday' => $monday,
            'days' => $days,
            'times' => $times,
            'rooms' => $rooms,
            'bookings' => $bookings,
            'csrfToken' => $_SESSION['reservation_csrf'] ??= bin2hex(random_bytes(32)),
            'notice' => $_SESSION['reservation_notice'] ?? null,
            'error' => $error,
            'form' => $form,
        ]);
        unset($_SESSION['reservation_notice']);
    }

    private function validate(array $data, array $days, array $times, array $rooms, DateTimeImmutable $now): ?string
    {
        if (!isset($days[$data['day']]) || !in_array($data['start'], $times, true)
            || !in_array($data['end'], $times, true) || $data['end'] <= $data['start']) {
            return 'Wybierz prawidłowy dzień i godziny rezerwacji.';
        }
        if ($data['day'] . ' ' . $data['start'] < $now->format('Y-m-d H:i')) {
            return 'Wybierz termin, który jeszcze się nie rozpoczął.';
        }
        if (!isset($rooms[$data['room']])) {
            return 'Wybierz salę z listy.';
        }
        $capacity = $rooms[$data['room']]['capacity'];
        if (!filter_var($data['people'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $capacity]])) {
            return "Podaj liczbę osób od 1 do $capacity.";
        }
        if (!preg_match('/\A(?=.*\S)[^\x00\r\n]{1,150}\z/u', $data['purpose'])) {
            return 'Podaj cel rezerwacji (do 150 znaków).';
        }
        if (!preg_match('/\A[^\x00]{0,500}\z/u', $data['notes'])) {
            return 'Uwagi mogą mieć maksymalnie 500 znaków.';
        }
        return null;
    }

    public function cancel(int $id): void
    {
        $user = $this->currentUser();
        if (!$this->validToken() || !$this->reservations->cancel($id, $user->getId())) {
            http_response_code(403);
            echo 'Nie można anulować tej rezerwacji. Odśwież harmonogram i sprawdź uprawnienia.';
            return;
        }

        $_SESSION['reservation_notice'] = 'Anulowano rezerwację.';
        $day = $this->selectedDay(new DateTimeImmutable('now', new DateTimeZone('Europe/Warsaw')));
        header('Location: /reservations?week=' . $day->format('Y-m-d'), true, 303);
    }
}
