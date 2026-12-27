<?php
$months = ['Styczeń', 'Luty', 'Marzec', 'Kwiecień', 'Maj', 'Czerwiec',
    'Lipiec', 'Sierpień', 'Wrzesień', 'Październik', 'Listopad', 'Grudzień'];
$weekdays = ['Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob', 'Ndz'];
$month = $first->format('Y-m');
$hasEvents = false;
?>
<section class="calendar">
  <header class="page-head">
    <h1>Kalendarz</h1>
    <a class="btn btn--ghost" href="/calendar">
      <svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg>Dzisiaj
    </a>
  </header>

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
          <?php foreach ($events as $event): ?>
            <?php $start = $event->getStartsAt(); $end = $event->getEndsAt(); ?>
            <button type="button" class="calendar__event" aria-haspopup="dialog"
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

  <dialog class="calendar__dialog" aria-labelledby="event-title">
    <small data-detail="category"></small>
    <h2 id="event-title"></h2>
    <p data-detail="period"></p>
    <p data-detail="location"></p>
    <form method="dialog"><button class="btn btn--ghost">Zamknij</button></form>
  </dialog>
</section>
