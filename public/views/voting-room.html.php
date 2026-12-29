<?php
declare(strict_types=1);

require __DIR__ . '/partials/head.html.php';
require __DIR__ . '/partials/icons.html.php';

$quorum = intdiv($poll['eligible_count'], 2) + 1;
$hasQuorum = $poll['present'] >= $quorum;
$deadline = (new DateTimeImmutable($poll['closes_at']))->setTimezone(new DateTimeZone('Europe/Warsaw'));
$path = '/voting/' . $poll['id'];
$icons = ['za' => 'M5 12l5 5L20 7', 'przeciw' => 'M6 6l12 12M18 6 6 18', 'wstrzymuje' => 'M5 12h14'];
?>
<header class="room-bar">
  <a class="btn btn--ghost btn--sm" href="/voting" data-leave><svg class="icon" style="transform:rotate(180deg)"><use href="#i-arrow"/></svg><?= $poll['active'] ? 'Opuść salę' : 'Głosowania' ?></a>
  <?php if ($poll['active']): ?>
    <span class="room-time"><span>Zamknięcie za </span><strong class="mono" role="timer" data-seconds="<?= $poll['seconds'] ?>"><?= gmdate('H:i:s', (int) $poll['seconds']) ?></strong></span>
  <?php else: ?>
    <span class="room-time">Zakończono <span><?= $deadline->format('d.m.Y · H:i') ?></span></span>
  <?php endif; ?>
  <div class="segmented" role="group" aria-label="Motyw">
    <?php foreach (['light' => 'sun', 'dark' => 'moon', 'system' => 'monitor'] as $mode => $icon): ?>
      <button class="segmented__opt" type="button" data-theme-set="<?= $mode ?>" aria-label="<?= ['light' => 'Jasny', 'dark' => 'Ciemny', 'system' => 'Systemowy'][$mode] ?>"><svg class="icon"><use href="#i-<?= $icon ?>"/></svg></button>
    <?php endforeach; ?>
  </div>
</header>
<main class="room" data-room="<?= $path ?>">
  <div>
    <?php if ($error): ?><p role="alert" class="poll-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <section class="resolution">
      <svg viewBox="0 0 360 128" aria-hidden="true">
        <path d="M2 128A190 190 0 0 1 358 128M16 128A177 177 0 0 1 344 128"/>
        <circle cx="180" cy="79" r="37"/><circle cx="180" cy="79" r="33"/>
        <use href="#i-vote" x="164" y="63" width="32" height="32" stroke-width="1.5"/>
      </svg>
      <p class="resolution-label"><?= $poll['active'] ? 'Głosowanie tajne' : 'Wyniki głosowania' ?> · Nr <?= $poll['id'] ?></p>
      <h1><?= htmlspecialchars($poll['title']) ?></h1>
      <?php if ($poll['description'] !== ''): ?>
        <p class="resolution-description"><?= htmlspecialchars($poll['description']) ?></p>
      <?php endif; ?>
    </section>
    <?php if (!$poll['active']): ?>
      <section class="poll-panel">
        <h2>Oddane głosy <span class="badge"><?= $poll['total'] ?></span></h2>
        <?php foreach ($options as $key => $label): ?>
          <div class="result result--<?= $key ?>">
            <span><?= $key === 'wstrzymuje' ? 'Wstrzymano się' : $label ?></span>
            <progress aria-label="<?= $label ?>" max="<?= max(1, $poll['total']) ?>" value="<?= $poll[$key] ?>"></progress>
            <b><?= $poll[$key] ?></b>
          </div>
        <?php endforeach; ?>
      </section>
    <?php elseif ($poll['voted']): ?>
      <section class="poll-panel poll-empty" role="status" data-voted>
        <svg class="icon"><use href="#i-check"/></svg>
        <h2>Twój głos został zapisany</h2>
        <p class="poll-note">Wyniki pojawią się tutaj po zamknięciu głosowania.</p>
      </section>
    <?php else: ?>
      <form class="poll-panel ballot" action="<?= $path ?>/vote" method="post">
        <input type="hidden" name="csrf_token" value="<?= $votingToken ?>">
        <fieldset>
          <legend>Twój głos</legend>
          <div class="ballot-options">
            <?php foreach ($options as $key => $label): ?>
              <label class="option result--<?= $key ?>">
                <input type="radio" name="vote" value="<?= $key ?>" required>
                <svg class="icon" viewBox="0 0 24 24"><path d="<?= $icons[$key] ?>"/></svg>
                <?= $label ?>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="poll-actions">
          <p class="poll-note" aria-live="polite" data-selection>Po oddaniu głosu nie możesz go zmienić.</p>
          <button type="submit" class="btn">Oddaj głos<svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </form>
    <?php endif; ?>
  </div>
  <aside class="room-rail" aria-label="Przebieg głosowania">
    <?php if ($canClose): ?>
      <section class="poll-panel">
        <h2>Kod sesji</h2>
        <strong class="room-pin mono"><?= htmlspecialchars($poll['pin']) ?></strong>
        <p class="poll-note">Podaj kod uczestnikom posiedzenia.</p>
      </section>
    <?php endif; ?>
    <section class="poll-panel" data-quorum="<?= $quorum ?>" data-eligible="<?= $poll['eligible_count'] ?>">
      <h2>Obecność <span data-badge class="badge <?= $hasQuorum ? 'badge--success' : 'badge--warning' ?>"><?= $hasQuorum ? 'Kworum' : 'Brak kworum' ?></span></h2>
      <div class="attendance">
        <svg viewBox="0 0 200 104" aria-hidden="true">
          <path d="M8 96a92 92 0 0 1 184 0"/>
          <path data-arc pathLength="<?= $poll['eligible_count'] ?>" stroke-dasharray="<?= $poll['present'] ?> <?= $poll['eligible_count'] ?>" d="M8 96a92 92 0 0 1 184 0"/>
        </svg>
        <div><strong data-present><?= $poll['present'] ?></strong> / <?= $poll['eligible_count'] ?></div>
      </div>
      <p class="poll-note">Próg kworum · <?= $quorum ?> z <?= $poll['eligible_count'] ?></p>
      <div class="cast-count">Oddane głosy <strong data-cast><?= $poll['total'] ?> / <?= $poll['present'] ?></strong></div>
      <progress data-meter max="<?= $poll['present'] ?>" value="<?= $poll['total'] ?>" aria-label="Oddane głosy"></progress>
      <p class="poll-note"><?= $poll['active'] ? 'Zamknięcie' : 'Zakończono' ?> · <?= $deadline->format('d.m.Y H:i') ?></p>
    </section>
    <?php if ($canClose): ?>
      <form method="post" action="<?= $path ?>/close" data-close>
        <input type="hidden" name="csrf_token" value="<?= $votingToken ?>">
        <button type="submit" class="btn btn--ghost">Zakończ głosowanie</button>
      </form>
    <?php endif; ?>
    <p class="poll-note" role="status" data-connection hidden>Nie udało się odświeżyć danych. Ponawiam próbę…</p>
  </aside>
</main>
<script src="/js/theme.js" defer></script>
<?php if ($poll['active']): ?><script src="/js/voting.js" defer></script><?php endif; ?>
</body>
</html>
