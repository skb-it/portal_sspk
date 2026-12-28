<?php
declare(strict_types=1);

$months = ['', 'sty', 'lut', 'mar', 'kwi', 'maj', 'cze', 'lip', 'sie', 'wrz', 'paź', 'lis', 'gru'];
$weekdays = ['', 'Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob', 'Ndz'];
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$shortDate = static fn ($day) => $day->format('j') . ' ' . $months[$day->format('n')];
$sunday = $monday->modify('+6 days');
$week = $monday->format('Y-m-d');
$today = $now->format('Y-m-d');
$current = $now->format('Y-m-d H:i');
$hasSlots = $sunday->format('Y-m-d') . ' 19:30' >= $current;
$colors = ['--cat-1', '--cat-2', '--cat-3'];
$roomColors = [];
foreach (array_keys($rooms) as $index => $id) {
    $roomColors[$id] = $colors[$index % count($colors)];
}
?>
<section class="reservations" data-selected="<?= $selected->format('Y-m-d') ?>">
  <header class="page-head">
    <div>
      <h1>Rezerwacje sal</h1>
      <p class="page-head__sub">Wybierz wolny termin w harmonogramie.<span> Przeciągnij, aby zaznaczyć kilka przedziałów.</span></p>
    </div>
    <?php if ($hasSlots): ?>
      <button class="btn" type="button" data-new-booking aria-haspopup="dialog">
        <svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg>Nowa rezerwacja
      </button>
    <?php else: ?>
      <a class="btn" href="/reservations?week=<?= $now->modify('+1 day')->format('Y-m-d') ?>#nowa-rezerwacja">Nowa rezerwacja</a>
    <?php endif; ?>
  </header>

  <?php if ($notice): ?><p class="schedule-notice" role="status"><?= $escape($notice) ?></p><?php endif; ?>

  <section class="schedule" aria-labelledby="week-label">
    <nav class="weeknav" aria-label="Wybór tygodnia">
      <a class="icon-btn" href="?week=<?= $monday->modify('-1 week')->format('Y-m-d') ?>" aria-label="Poprzedni tydzień">
        <svg class="icon" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
      </a>
      <h2 id="week-label">
        <?= $monday->format('m') === $sunday->format('m') ? $monday->format('j') : $shortDate($monday) ?>
        <?= $monday->format('Y') !== $sunday->format('Y') ? $monday->format('Y') : '' ?>
        – <?= $shortDate($sunday) ?> <?= $sunday->format('Y') ?>
      </h2>
      <a class="icon-btn" href="?week=<?= $monday->modify('+1 week')->format('Y-m-d') ?>" aria-label="Następny tydzień">
        <svg class="icon" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
      </a>
      <a class="btn btn--ghost btn--sm" href="/reservations">Dzisiaj</a>
    </nav>
    <div class="room-filters" role="group" aria-label="Filtr sal">
      <button type="button" data-filter="" aria-pressed="true">Wszystkie sale</button>
      <?php foreach ($rooms as $id => $room): ?>
        <button type="button" data-filter="<?= $id ?>" aria-pressed="false" style="--room:var(<?= $roomColors[$id] ?>)">
          <i class="room-dot"></i><?= $escape($room['name']) ?> <small><?= $room['capacity'] ?> os.</small>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="week-head">
      <span><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg></span>
      <?php foreach ($days as $date => $day): ?>
        <button type="button" data-pick="<?= $date ?>" aria-pressed="<?= $selected == $day ? 'true' : 'false' ?>"
                <?= $date === $today ? 'aria-current="date"' : '' ?>>
          <?= $weekdays[$day->format('N')] ?><strong><?= $day->format('j') ?></strong>
        </button>
      <?php endforeach; ?>
    </div>
    <div class="week-body">
      <div class="time-scale" aria-hidden="true">
        <?php foreach ($times as $i => $time): ?>
          <?php if ($i % 2 === 0): ?><span><?= $time ?></span><?php endif; ?>
        <?php endforeach; ?>
      </div>
      <?php foreach ($days as $date => $day): ?>
        <div class="week-day <?= $day->format('N') >= 6 ? 'weekend' : '' ?> <?= $date === $today ? 'today' : '' ?> <?= $selected == $day ? 'picked' : '' ?>"
             data-day="<?= $date ?>">
          <?php foreach (array_slice($times, 0, -1) as $time): ?>
            <button type="button" class="slot" data-time="<?= $time ?>" <?= $date . ' ' . $time < $current ? 'disabled' : '' ?>
                    aria-label="Zarezerwuj salę, <?= $day->format('d.m.Y') ?>, <?= $time ?>" aria-haspopup="dialog"></button>
          <?php endforeach; ?>
          <?php foreach ($bookings[$date] ?? [] as $booking): ?>
            <?php
            $id = $booking['room_id'];
            $period = $booking['start_time'] . '–' . $booking['end_time'];
            $mine = $booking['user_id'] === $user->getId();
            $label = $rooms[$id]['name'] . ' · ' . $period . ' · ' . $booking['purpose'];
            ?>
            <button class="booking" type="button" style="--room:var(<?= $roomColors[$id] ?>)"
                    data-room="<?= $id ?>" data-start="<?= $booking['start_time'] ?>" data-end="<?= $booking['end_time'] ?>"
                    data-people="<?= $booking['people'] ?>" data-notes="<?= $escape($booking['notes']) ?>"
                    <?php if ($mine || $user->isAdmin()): ?>
                      data-cancel-url="/reservations/<?= $booking['id'] ?>/cancel?week=<?= $date ?>"
                    <?php endif; ?>
                    title="<?= $escape($label) ?>" aria-label="<?= $escape($label) ?>" aria-haspopup="dialog">
              <strong><?= $escape($booking['purpose']) ?></strong>
              <span><?= $period ?></span>
              <span><?= $escape($rooms[$id]['name']) ?></span>
            </button>
          <?php endforeach; ?>
          <?php if ($date === $today && $now->format('H:i') >= '08:00' && $now->format('H:i') < '20:00'): ?>
            <div class="now-line" style="top:<?= (($now->format('G') - 8) * 60 + $now->format('i')) / 720 * 100 ?>%"></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <dialog id="booking-sheet" class="reservation-dialog" aria-labelledby="booking-title" <?= $error ? 'open' : '' ?>>
    <form method="post" action="/reservations?week=<?= $week ?>" id="booking-form">
      <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
      <header>
        <h2 id="booking-title">Nowa rezerwacja</h2>
        <button class="icon-btn" type="button" data-close aria-label="Zamknij"><svg class="icon"><use href="#i-x"/></svg></button>
      </header>
      <?php if ($error): ?><p class="reservation-error" role="alert"><?= $escape($error) ?></p><?php endif; ?>
      <label>Dzień
        <select name="day" required>
          <?php foreach ($days as $date => $day): ?>
            <option value="<?= $date ?>" <?= ($form['day'] ?? '') === $date ? 'selected' : '' ?>
                    <?= $date . ' 19:30' < $current ? 'disabled' : '' ?>><?= $weekdays[$day->format('N')] ?>, <?= $shortDate($day) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <div class="booking-times">
        <?php foreach (['start' => 'Od', 'end' => 'Do'] as $name => $label): ?>
          <label><?= $label ?>
            <select name="<?= $name ?>" required>
              <?php foreach ($times as $time): ?>
                <option <?= ($form[$name] ?? '') === $time ? 'selected' : '' ?>><?= $time ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        <?php endforeach; ?>
      </div>
      <fieldset class="room-options">
        <legend>Sala</legend>
        <?php foreach ($rooms as $id => $room): ?>
          <label style="--room:var(<?= $roomColors[$id] ?>)">
            <input type="radio" name="room" value="<?= $id ?>" required data-capacity="<?= $room['capacity'] ?>"
                   <?= (int) ($form['room'] ?? 0) === $id ? 'checked' : '' ?>>
            <i class="room-dot"></i><span><?= $escape($room['name']) ?><small>Do <?= $room['capacity'] ?> osób</small></span>
            <small data-state></small>
          </label>
        <?php endforeach; ?>
      </fieldset>
      <label>Cel rezerwacji
        <input name="purpose" maxlength="150" required placeholder="Np. Posiedzenie Komisji Kultury" value="<?= $escape($form['purpose'] ?? '') ?>">
      </label>
      <label>Liczba osób
        <input name="people" type="number" min="1" required value="<?= $escape($form['people'] ?? 1) ?>">
      </label>
      <label>Uwagi (opcjonalnie)
        <textarea name="notes" rows="2" maxlength="500"><?= $escape($form['notes'] ?? '') ?></textarea>
      </label>
      <p class="reservation-error" data-conflict aria-live="polite" hidden></p>
      <footer>
        <button type="button" class="btn btn--ghost" data-close>Anuluj</button>
        <button type="submit" class="btn">Zarezerwuj</button>
      </footer>
    </form>
  </dialog>

  <dialog id="booking-details" class="reservation-dialog" aria-labelledby="details-title">
    <small data-place></small>
    <h2 id="details-title"></h2>
    <p data-period></p>
    <p data-count></p>
    <p data-notes></p>
    <footer>
      <form method="post" hidden>
        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
        <button class="btn" type="submit">Anuluj rezerwację</button>
      </form>
      <button class="btn btn--ghost" type="button" data-close autofocus>Zamknij</button>
    </footer>
  </dialog>
</section>
