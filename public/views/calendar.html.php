<?php
$months = ['Styczeń', 'Luty', 'Marzec', 'Kwiecień', 'Maj', 'Czerwiec',
    'Lipiec', 'Sierpień', 'Wrzesień', 'Październik', 'Listopad', 'Grudzień'];
$weekdays = ['Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob', 'Ndz'];
$month = $first->format('Y-m');
$defaultDate = str_starts_with($today, $month) ? $today : $first->format('Y-m-d');
$hasEvents = false;
$hasDeletableEvents = false;
?>
<section class="calendar">
  <header class="page-head">
    <h1>Kalendarz</h1>
    <div class="page-head__actions">
      <a class="btn btn--ghost" href="/calendar">
        <svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg>Dzisiaj
      </a>
      <?php if ($canCreate): ?>
        <button class="btn" type="button" data-add-event="<?= $defaultDate ?>" aria-haspopup="dialog"
                commandfor="event-editor" command="show-modal">
          <svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg>Dodaj wydarzenie
        </button>
      <?php endif; ?>
    </div>
  </header>

  <?php if (!$form && $error): ?>
    <p class="calendar__error" role="alert"><?= htmlspecialchars($error) ?></p>
  <?php elseif ($notice): ?>
    <p class="calendar__notice" role="status"><?= htmlspecialchars($notice) ?></p>
  <?php endif; ?>

  <div class="calendar__panel">
    <nav class="calendar__toolbar" aria-label="Wybór miesiąca">
      <a class="icon-btn" aria-label="Poprzedni miesiąc" href="?month=<?= $first->modify('-1 month')->format('Y-m') ?>">
        <svg class="icon" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
      </a>
      <h2><?= $months[(int) $first->format('n') - 1] ?> <span><?= $first->format('Y') ?></span></h2>
      <a class="icon-btn" aria-label="Następny miesiąc" href="?month=<?= $first->modify('+1 month')->format('Y-m') ?>">
        <svg class="icon" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
      </a>
    </nav>

    <div class="calendar__grid">
      <?php foreach ($weekdays as $weekday): ?>
        <div class="calendar__weekday"><?= $weekday ?></div>
      <?php endforeach; ?>

      <?php foreach ($days as $date => ['day' => $day, 'events' => $events]): ?>
        <?php
        $outside = $day->format('Y-m') !== $month;
        $hasEvents = $hasEvents || (!$outside && $events);
        ?>
        <div class="calendar__day <?= $outside ? 'is-outside' : '' ?> <?= !$events ? 'is-empty' : '' ?> <?= $date === $today ? 'is-today' : '' ?>">
          <time datetime="<?= $date ?>" <?= $date === $today ? 'aria-current="date"' : '' ?>>
            <span><?= $day->format('j') ?></span>
            <small><?= $weekdays[(int) $day->format('N') - 1] ?></small>
          </time>
          <?php if ($canCreate): ?>
            <button type="button" class="calendar__add" data-add-event="<?= $date ?>"
                    aria-label="Dodaj wydarzenie na <?= $day->format('d.m.Y') ?>" aria-haspopup="dialog"></button>
          <?php endif; ?>
          <?php foreach ($events as $event): ?>
            <?php
            $start = $event->getStartsAt();
            $end = $event->getEndsAt();
            $canDelete = $event->canBeDeletedBy($user);
            $hasDeletableEvents = $hasDeletableEvents || $canDelete;
            ?>
            <button type="button" class="calendar__event" aria-haspopup="dialog"
                    <?php if ($canDelete): ?>
                      data-delete-url="/calendar/<?= $event->getId() ?>/delete?month=<?= $month ?>"
                    <?php endif; ?>
                    style="--category: <?= $event->getCategoryColorVar() ?>"
                    data-location="<?= htmlspecialchars($event->getLocation()) ?>"
                    data-category="<?= htmlspecialchars($event->getCategory()) ?>"
                    data-period="<?= $start->format('d.m.Y H:i') ?> – <?= $end->format($start->format('Y-m-d') === $end->format('Y-m-d') ? 'H:i' : 'd.m.Y H:i') ?>">
              <small><?= $start->format('Y-m-d') === $date ? $start->format('H:i') : 'Kontynuacja' ?></small>
              <span><?= htmlspecialchars($event->getTitle()) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (!$hasEvents): ?>
      <p class="calendar__empty">W tym miesiącu nie ma zaplanowanych wydarzeń.</p>
    <?php endif; ?>
  </div>

  <dialog class="calendar__dialog" id="event-details" aria-labelledby="event-title">
    <small data-detail="category"></small>
    <h2 id="event-title"></h2>
    <p data-detail="period"></p>
    <p data-detail="location"></p>
    <form method="dialog" class="calendar__actions">
      <?php if ($hasDeletableEvents): ?>
        <button type="button" class="btn calendar__delete" data-delete hidden>Usuń wydarzenie</button>
      <?php endif; ?>
      <button class="btn btn--ghost" autofocus>Zamknij</button>
    </form>
    <?php if ($hasDeletableEvents): ?>
      <form method="post" id="event-delete" hidden>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <p role="alert">Usunąć całe wydarzenie z kalendarza? Tej operacji nie można cofnąć.</p>
        <div class="calendar__actions">
          <button type="button" class="btn btn--ghost" data-back>Anuluj</button>
          <button type="submit" class="btn calendar__delete">Usuń</button>
        </div>
      </form>
    <?php endif; ?>
  </dialog>

  <?php if ($canCreate): ?>
  <dialog class="calendar__dialog calendar__editor" id="event-editor" aria-labelledby="editor-title" <?= $form && $error ? 'open' : '' ?>>
    <h2 id="editor-title">Dodaj wydarzenie</h2>
    <form method="post" action="/calendar?month=<?= $month ?>">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
      <?php if ($form && $error): ?>
        <p class="calendar__error" role="alert"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <label>Tytuł
        <input name="title" required maxlength="150" autofocus placeholder="Np. Spotkanie zespołu"
               value="<?= htmlspecialchars($form['title'] ?? '') ?>">
      </label>
      <div class="calendar__dates">
        <label>Rozpoczęcie
          <input type="datetime-local" name="starts_at" required min="1000-01-01T00:00" max="9999-12-31T23:59"
                 value="<?= htmlspecialchars($form['starts_at'] ?? $defaultDate . 'T17:00') ?>">
        </label>
        <label>Zakończenie
          <input type="datetime-local" name="ends_at" required min="1000-01-01T00:00" max="9999-12-31T23:59"
                 value="<?= htmlspecialchars($form['ends_at'] ?? $defaultDate . 'T18:00') ?>">
        </label>
      </div>
      <label>Kategoria
        <select name="category" required>
          <?php foreach ($categories as $category): ?>
            <option <?= ($form['category'] ?? '') === $category ? 'selected' : '' ?>><?= htmlspecialchars($category) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Miejsce (opcjonalnie)
        <input name="location" maxlength="150" placeholder="Np. Sala Senacka lub online"
               value="<?= htmlspecialchars($form['location'] ?? '') ?>">
      </label>
      <div class="calendar__actions">
        <button type="button" class="btn btn--ghost" commandfor="event-editor" command="close" data-cancel>Anuluj</button>
        <button type="submit" class="btn">Zapisz wydarzenie</button>
      </div>
    </form>
  </dialog>
  <?php endif; ?>
</section>
