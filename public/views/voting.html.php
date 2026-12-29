<?php
declare(strict_types=1);

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$localTime = static fn (string $value): string => (new DateTimeImmutable($value))
    ->setTimezone(new DateTimeZone('Europe/Warsaw'))->format('d.m.Y · H:i');
?>
<section class="voting">
  <header class="page-head">
    <div>
      <h1>Głosowania</h1>
      <p class="page-head__sub">Sala głosowań i wyniki zakończonych obrad</p>
    </div>
    <a class="btn btn--ghost" href="/voting"><svg class="icon" aria-hidden="true"><path d="M3 11a9 9 0 1 1 2 7M3 4v7h7"/></svg>Odśwież</a>
  </header>

  <?php if ($error): ?><p role="alert" class="poll-error"><?= $escape($error) ?></p><?php endif; ?>

  <?php if ($activePoll): ?>
    <section class="poll-panel poll-live">
      <div>
        <span class="badge badge--success"><span class="dot dot--live"></span>Na żywo</span>
        <h2><?= $escape($activePoll['title']) ?></h2>
        <p class="poll-note">Zamknięcie <?= $localTime($activePoll['closes_at']) ?> · Oddane głosy <?= $activePoll['total'] ?>/<?= $activePoll['present'] ?></p>
      </div>
      <?php require __DIR__ . '/partials/voting-entry.html.php'; ?>
    </section>
  <?php elseif ($canCreate): ?>
    <section class="poll-panel">
      <h2><svg class="icon"><use href="#i-vote"/></svg>Nowe głosowanie</h2>
      <form class="poll-create" action="/voting" method="post">
        <input type="hidden" name="csrf_token" value="<?= $votingToken ?>">
        <label>Tytuł uchwały
          <input name="title" value="<?= $escape($form['title'] ?? '') ?>" required maxlength="180" placeholder="Np. Przyjęcie budżetu Samorządu na rok 2027">
        </label>
        <label>Czas w minutach
          <input name="minutes" type="number" min="1" max="1440" required value="<?= $escape($form['minutes'] ?? '5') ?>">
        </label>
        <label class="poll-wide">Treść lub uzasadnienie (opcjonalnie)
          <textarea name="description" rows="4" maxlength="3000" placeholder="Co powinni wiedzieć uczestnicy przed oddaniem głosu?"><?= $escape($form['description'] ?? '') ?></textarea>
        </label>
        <div class="poll-wide poll-actions">
          <p class="poll-note">Głosowanie tajne. Po otwarciu sali otrzymasz kod dla uczestników.</p>
          <button class="btn" type="submit">Otwórz głosowanie<svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </form>
    </section>
  <?php else: ?>
    <section class="poll-panel poll-empty">
      <svg class="icon"><use href="#i-vote"/></svg>
      <h2>Brak aktywnego głosowania</h2>
      <p class="poll-note">Gdy przewodniczący otworzy salę, odśwież stronę i wpisz kod sesji.</p>
    </section>
  <?php endif; ?>

  <section class="poll-panel">
    <h2>Archiwum głosowań <span class="badge"><?= count($history) ?></span></h2>
    <?php if (!$history): ?>
      <p class="poll-note">Tutaj pojawią się wyniki po zamknięciu pierwszego głosowania.</p>
    <?php endif; ?>
    <?php foreach ($history as $item): ?>
      <a class="poll-history" href="/voting/<?= $item['id'] ?>">
        <div>
          <p class="poll-note"><?= $localTime($item['closes_at']) ?></p>
          <strong><?= $escape($item['title']) ?></strong>
        </div>
        <div class="poll-tally">
          <span>Za <b><?= $item['za'] ?></b></span>
          <span>Przeciw <b><?= $item['przeciw'] ?></b></span>
          <span>Wstrzymano się <b><?= $item['wstrzymuje'] ?></b></span>
        </div>
        <svg class="icon"><use href="#i-arrow"/></svg>
      </a>
    <?php endforeach; ?>
  </section>
</section>
