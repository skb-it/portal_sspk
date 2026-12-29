<?php

declare(strict_types=1);

use App\Database;
use App\Repository\VotingRepository;

require dirname(__DIR__) . '/vendor/autoload.php';

function check(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

$db = (new Database())->connect();
$db->beginTransaction();
try {
    // Prywatny schemat testowy. Całość wycofujemy także po nieudanej asercji.
    $schema = 'test_voting_' . bin2hex(random_bytes(6));
    $db->exec("CREATE SCHEMA $schema");
    $db->exec("SET LOCAL search_path TO $schema");
    $db->exec('CREATE TABLE users (id BIGINT PRIMARY KEY)');
    $db->exec('INSERT INTO users VALUES (1), (2), (3)');
    $db->exec(file_get_contents(dirname(__DIR__) . '/src/database/07-voting.sql'));

    $repo = new VotingRepository($db);
    $id = $repo->open(1, 'Budżet', 'Opis', 5);
    check($id !== null && $repo->open(1, 'Drugie', '', 1) === null, 'Jedno otwarte głosowanie');
    $chair = $repo->current(1);
    check($chair['joined'] && strlen($chair['pin']) === 6, 'Prowadzący otrzymuje kod');
    check($repo->current(2)['pin'] === null, 'Kod ukryty dla członków');
    check(!$repo->cast($id, 2, 'za'), 'Wymagane wejście do sali');
    $wrongPin = $chair['pin'] === '000000' ? '000001' : '000000';
    check(!$repo->join($id, 2, $wrongPin) && !$repo->join($id, 2, $chair['pin']), 'Odstęp między próbami');
    $db->exec('UPDATE poll_participants SET retry_after = NULL');
    check($repo->join($id, 2, $chair['pin']) && $repo->join($id, 3, $chair['pin']), 'Wejście z kodem');
    $db->exec('INSERT INTO users VALUES (4)');
    check(!$repo->join($id, 4, $chair['pin']), 'Stała lista uprawnionych');
    check(!$repo->cast($id, 1, 'inna'), 'Nieprawidłowa opcja');
    check($repo->cast($id, 1, 'za') && !$repo->cast($id, 1, 'przeciw'), 'Jeden głos na konto');
    check($repo->cast($id, 2, 'wstrzymuje'), 'Wstrzymanie od głosu');
    $poll = $repo->current(1);
    check($poll['present'] === 3 && $poll['total'] === 2 && $poll['za'] === null && !$repo->history(), 'Ukryte wyniki');
    check(!$repo->close($id, 2) && $repo->close($id, 1), 'Zamknięcie przez prowadzącego');
    // CURRENT_TIMESTAMP jest stały w obrębie testowej transakcji.
    $db->exec("UPDATE polls SET opened_at = now() - interval '1 minute', closes_at = now()");
    check(!$repo->cast($id, 3, 'przeciw') && !$repo->current(1), 'Koniec głosowania');
    $results = $repo->history()[0];
    check($results['za'] === 1 && $results['przeciw'] === 0 && $results['wstrzymuje'] === 1, 'Wyniki');
    check($repo->open(1, 'Kolejne', '', 1) !== null, 'Następne głosowanie');
    echo "Testy głosowań zakończone pomyślnie.\n";
} finally {
    $db->rollBack();
}
