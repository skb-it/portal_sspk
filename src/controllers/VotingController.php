<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Model\User;
use App\Repository\UserRepository;
use App\Repository\VotingRepository;

final class VotingController extends AppController
{
    private User $user;

    public function __construct(private VotingRepository $voting, UserRepository $users)
    {
        $user = isset($_SESSION['user_id']) ? $users->findById($_SESSION['user_id']) : null;
        if (!$user) {
            $_SESSION = [];
            header('Location: /login');
            exit;
        }
        $this->user = $user;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? null;
            if (!is_string($token) || !isset($_SESSION['voting_csrf']) || !hash_equals($_SESSION['voting_csrf'], $token)) {
                http_response_code(403);
                exit('Formularz wygasł. Wróć do głosowań i odśwież stronę.');
            }
        }
        $_SESSION['voting_csrf'] ??= bin2hex(random_bytes(32));
    }

    public function index(): void
    {
        $this->lobby();
    }

    private function lobby(?string $error = null, array $form = []): void
    {
        $this->render('voting', [
            'pageTitle' => 'Głosowania',
            'pageCss' => 'voting.css',
            'activePoll' => $this->voting->current($this->user->getId()),
            'history' => $this->voting->history(),
            'canCreate' => $this->user->isChairperson(),
            'votingToken' => $_SESSION['voting_csrf'],
            'error' => $error,
            'form' => $form,
        ]);
    }

    public function create(): void
    {
        if (!$this->user->isChairperson()) {
            http_response_code(403);
            $this->lobby('Tylko przewodniczący może otworzyć głosowanie.');
            return;
        }

        $form = [];
        foreach (['title', 'description', 'minutes'] as $name) {
            $form[$name] = is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
        }
        $minutes = filter_var($form['minutes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1440]]);
        if (!preg_match('/\A(?=.*\S)[^\x00\r\n]{1,180}\z/u', $form['title'])
            || !preg_match('/\A[^\x00]{0,3000}\z/u', $form['description']) || !$minutes) {
            http_response_code(422);
            $this->lobby('Podaj tytuł do 180 znaków, opis do 3000 znaków i czas od 1 do 1440 minut.', $form);
            return;
        }
        $id = $this->voting->open($this->user->getId(), $form['title'], $form['description'], $minutes);
        if (!$id) {
            http_response_code(409);
            $this->lobby('Trwa już inne głosowanie.');
            return;
        }
        header("Location: /voting/$id", true, 303);
    }

    public function join(int $id): void
    {
        $pin = $_POST['pin'] ?? null;
        if (!is_string($pin) || !preg_match('/^[0-9]{6}$/D', $pin)
            || !$this->voting->join($id, $this->user->getId(), $pin)) {
            http_response_code(422);
            $this->lobby('Nie udało się dołączyć. Sprawdź kod i spróbuj ponownie za 3 sekundy.');
            return;
        }
        header("Location: /voting/$id", true, 303);
    }

    private function accessiblePoll(int $id): array
    {
        $poll = $this->voting->find($this->user->getId(), $id);
        if (!$poll) {
            http_response_code(404);
            exit('Nie znaleziono głosowania.');
        }
        if ($poll['active'] && !$poll['joined']) {
            header('Location: /voting', true, 303);
            exit;
        }
        return $poll;
    }

    public function room(int $id): void
    {
        $poll = $this->accessiblePoll($id);
        $this->render('voting-room', [
            'pageTitle' => $poll['active'] ? 'Sala głosowań' : 'Wyniki głosowania',
            'pageCss' => 'voting.css',
            'poll' => $poll,
            'options' => VotingRepository::OPTIONS,
            'canClose' => $this->user->isChairperson() && $poll['pin'] !== null,
            'votingToken' => $_SESSION['voting_csrf'],
            'error' => $_SESSION['voting_error'][$id] ?? null,
        ], null);
        unset($_SESSION['voting_error'][$id]);
    }

    public function status(int $id): void
    {
        $poll = $this->accessiblePoll($id);
        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        echo json_encode(array_intersect_key($poll, array_flip(['active', 'present', 'total', 'seconds', 'voted'])));
    }

    public function vote(int $id): void
    {
        $vote = $_POST['vote'] ?? null;
        if (!is_string($vote) || !$this->voting->cast($id, $this->user->getId(), $vote)) {
            $poll = $this->accessiblePoll($id);
            $_SESSION['voting_error'][$id] = match (true) {
                !$poll['active'] => 'Głosowanie już się zakończyło. Nie zapisano nowego głosu.',
                $poll['voted'] => 'Twój głos został już wcześniej zapisany.',
                default => 'Wybierz jedną z trzech opcji.',
            };
        } else {
            unset($_SESSION['voting_error'][$id]);
        }
        header("Location: /voting/$id", true, 303);
    }

    public function close(int $id): void
    {
        if (!$this->user->isChairperson() || !$this->voting->close($id, $this->user->getId())) {
            http_response_code(403);
            $this->lobby('Tylko prowadzący może zamknąć trwające głosowanie.');
            return;
        }
        header("Location: /voting/$id", true, 303);
    }
}
