<header class="page-head">
  <div>
    <h1>Dzień dobry, <?= htmlspecialchars($_SESSION['user_email'] ?? 'Samorządowcu') ?></h1>
    <p class="page-head__sub"><time datetime="2026-10-26">Poniedziałek, 26 października</time></p>
  </div>
  <div class="page-head__actions">
    <button class="btn btn--ghost" type="button" data-ai-toggle aria-expanded="false"><svg class="icon"><use href="#i-sparkle"/></svg>Asystent<span class="kbd"><span data-mod>⌘</span>J</span></button>
  </div>
</header>

<div class="widgets">
<!-- Upcoming events -->
<section class="card w-7" aria-labelledby="events-title">
  <header class="card__head">
    <h2 class="card__title" id="events-title">Nadchodzące</h2>
    <a class="link" href="/calendar">Kalendarz<svg class="icon"><use href="#i-arrow"/></svg></a>
  </header>
  <ul class="rows">
    <?php if (empty($events)): ?>
      <li class="row">
        <span class="row__meta">Brak nadchodzących wydarzeń.</span>
      </li>
    <?php else: ?>
      <?php foreach ($events as $event): ?>
        <li>
          <a class="row event" href="#">
            <time class="event__date" datetime="<?= $event->getStartsAt()->format('Y-m-d') ?>">
              <span><?= htmlspecialchars($event->getShortWeekday()) ?></span>
              <strong><?= $event->getStartsAt()->format('j') ?></strong>
            </time>
            <span class="row__main">
              <span class="row__title"><?= htmlspecialchars($event->getTitle()) ?></span>
              <span class="row__meta">
                <?= htmlspecialchars($event->getFormattedHours()) ?>
                <?php if ($event->getLocation() !== ''): ?>
                  · <?= htmlspecialchars($event->getLocation()) ?>
                <?php endif; ?>
              </span>
            </span>
            <span class="row__aside">
              <span class="badge badge--outline badge--dot" style="--dot: <?= htmlspecialchars($event->getCategoryColorVar()) ?>">
                <?= htmlspecialchars($event->getCategory()) ?>
              </span>
              <span class="event__when"><?= htmlspecialchars($event->getRelativeDayLabel()) ?></span>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    <?php endif; ?>
  </ul>
</section>
  <!-- Active voting -->
  <section class="vote w-5" aria-labelledby="vote-title">
    <svg class="vote__arch" viewBox="0 0 320 520" aria-hidden="true">
      <path d="M20 520V262.5A280 280 0 0 1 160 20A280 280 0 0 1 300 262.5V520"/>
      <path class="thin" d="M38 520V262.5A262 262 0 0 1 160 30.6A262 262 0 0 1 282 262.5V520M38 262.5H282M110 140V520M160 90V520M210 140V520"/>
    </svg>
    <div class="vote__content">
      <p class="vote__live"><span class="dot dot--live"></span>Na żywo</p>
      <h2 class="vote__title" id="vote-title">Posiedzenie Parlamentu: głosowanie nad uchwałą budżetową</h2>
      <p class="vote__meta">Zamknięcie o 20:30 · oddano 17 z 24 głosów</p>
      <form class="pin" action="/voting" method="get" novalidate>
        <label class="pin__label" for="pin">Kod sesji</label>
        <div class="pin__row">
          <input class="pin__input mono" id="pin" name="pin" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" placeholder="••••••" aria-describedby="pin-help pin-error">
          <button class="btn" type="submit">Wejdź do sali<svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
        <p class="pin__help" id="pin-help">6-cyfrowy kod poda przewodniczący posiedzenia.</p>
        <p class="pin__error" id="pin-error" role="alert" hidden>Kod ma 6 cyfr. Sprawdź go z przewodniczącym.</p>
      </form>
    </div>
  </section>

<!-- Announcements -->
  <section class="card w-7" aria-labelledby="notices-title">
    <header class="card__head">
      <h2 class="card__title" id="notices-title">Komunikaty</h2>
      <a class="link" href="#">Wszystkie<svg class="icon"><use href="#i-arrow"/></svg></a>
    </header>
    <ul class="rows">
      <li>
        <a class="row" href="#">
          <span class="row__main">
            <span class="row__title">Uchwała nr 14/2026 w sprawie podziału środków na koła naukowe</span>
            <span class="row__meta">Prezydium SSPK · 2 godz. temu</span>
          </span>
          <span class="row__aside">
            <span class="badge badge--outline badge--dot" style="--dot: var(--cat-1)">Uchwała</span>
          </span>
        </a>
      </li>
      <li>
        <a class="row" href="#">
          <span class="row__main">
            <span class="row__title">Nowe zasady rezerwacji sal w budynku Wydziału</span>
            <span class="row__meta">Komisja Cyfryzacji · wczoraj</span>
          </span>
          <span class="row__aside">
            <span class="badge badge--outline badge--dot" style="--dot: var(--cat-2)">Ogłoszenie</span>
          </span>
        </a>
      </li>
      <li>
        <a class="row" href="#">
          <span class="row__main">
            <span class="row__title">Nabór do zespołu organizacyjnego Juwenaliów 2027</span>
            <span class="row__meta">Komisja Kultury · 3 dni temu</span>
          </span>
          <span class="row__aside">
            <span class="badge badge--outline badge--dot" style="--dot: var(--cat-3)">Rekrutacja</span>
          </span>
        </a>
      </li>
    </ul>
  </section>
  <!-- My tasks -->
  <section class="card w-5" aria-labelledby="tasks-title">
    <header class="card__head">
      <h2 class="card__title" id="tasks-title">Moje zadania</h2>
      <span class="card__meta" data-task-count aria-live="polite">2 z 5</span>
      <a class="link" href="#">Wszystkie<svg class="icon"><use href="#i-arrow"/></svg></a>
    </header>
    <div class="progress" role="progressbar" aria-label="Ukończone zadania" aria-valuemin="0" aria-valuemax="5" aria-valuenow="2"><span style="--value: 40%"></span></div>
    <ul class="rows" data-tasks>
      <li class="task"><label class="check"><input type="checkbox"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span><span class="task__text">Rozliczyć fakturę za catering</span></label><span class="task__due task__due--overdue">po terminie</span></li>
      <li class="task"><label class="check"><input type="checkbox"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span><span class="task__text">Zarezerwować salę na szkolenie</span></label><span class="task__due">do 27 paź</span></li>
      <li class="task"><label class="check"><input type="checkbox"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span><span class="task__text">Zatwierdzić projekt plakatu Juwenaliów</span></label><span class="task__due">do 2 lis</span></li>
      <li class="task"><label class="check"><input type="checkbox" checked><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span><span class="task__text">Przesłać protokół z posiedzenia 19.10</span></label><span class="task__due">gotowe</span></li>
      <li class="task"><label class="check"><input type="checkbox" checked><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span><span class="task__text">Uzupełnić listę obecności</span></label><span class="task__due">gotowe</span></li>
    </ul>
  </section>

  <!-- Accesses -->
  <section class="card w-7" aria-labelledby="access-title">
    <header class="card__head">
      <h2 class="card__title" id="access-title">Dostępy</h2>
      <a class="link" href="#">Wszystkie<svg class="icon"><use href="#i-arrow"/></svg></a>
    </header>
    <ul class="rows">
      <li class="row access"><svg class="icon access__icon"><use href="#i-printer"/></svg><span class="row__main"><span class="row__title">Drukarka Wi-Fi</span><span class="row__meta">Biuro SSPK · do 30.06.2027</span></span><span class="row__aside"><span class="badge badge--success badge--dot">Aktywny</span></span></li>
      <li class="row access"><svg class="icon access__icon"><use href="#i-key"/></svg><span class="row__main"><span class="row__title">Klucz do biura</span><span class="row__meta">Odbiór na portierni</span></span><span class="row__aside"><span class="badge badge--dot" data-status>Brak dostępu</span><button class="btn btn--secondary btn--sm" type="button" data-request-access>Poproś</button></span></li>
      <li class="row access"><svg class="icon access__icon"><use href="#i-drive"/></svg><span class="row__main"><span class="row__title">Dysk Google SSPK</span><span class="row__meta">Folder: Komisja Cyfryzacji</span></span><span class="row__aside"><span class="badge badge--success badge--dot">Aktywny</span></span></li>
      <li class="row access"><svg class="icon access__icon"><use href="#i-palette"/></svg><span class="row__main"><span class="row__title">Konto Canva Pro</span><span class="row__meta">Materiały promocyjne</span></span><span class="row__aside"><span class="badge badge--dot" data-status>Brak dostępu</span><button class="btn btn--secondary btn--sm" type="button" data-request-access>Poproś</button></span></li>
      <li class="row access"><svg class="icon access__icon"><use href="#i-room"/></svg><span class="row__main"><span class="row__title">Sala konferencyjna</span><span class="row__meta">Rezerwacje bez akceptacji · wysłano 24 paź</span></span><span class="row__aside"><span class="badge badge--warning badge--dot">Oczekuje</span></span></li>
    </ul>
  </section>

  <?php if (($_SESSION['user_permission'] ?? '') === 'admin'): ?>
    <!-- KOMISJA ONLY: pending access requests -->
    <section class="card w-5" aria-labelledby="requests-title">
      <header class="card__head">
        <h2 class="card__title" id="requests-title">Prośby o dostęp</h2>
        <span class="card__meta">7 · Komisja Cyfryzacji</span>
      </header>
      <ul class="rows">
        <li class="row request" data-label="Klucz do biura · Kacper W.">
          <span class="avatar" aria-hidden="true">KW</span>
          <span class="row__main"><span class="row__title">Kacper Wiśniewski</span><span class="row__meta">Klucz do biura · 2 godz. temu</span></span>
          <span class="row__aside">
            <button class="icon-btn icon-btn--ok" type="button" data-resolve="approve" aria-label="Zatwierdź: Kacper Wiśniewski"><svg class="icon"><use href="#i-check"/></svg></button>
            <button class="icon-btn icon-btn--danger" type="button" data-resolve="reject" aria-label="Odrzuć: Kacper Wiśniewski"><svg class="icon"><use href="#i-x"/></svg></button>
          </span>
        </li>
        <li class="row request" data-label="Konto Canva Pro · Maja Z.">
          <span class="avatar" aria-hidden="true">MZ</span>
          <span class="row__main"><span class="row__title">Maja Zielińska</span><span class="row__meta">Konto Canva Pro · 5 godz. temu</span></span>
          <span class="row__aside">
            <button class="icon-btn icon-btn--ok" type="button" data-resolve="approve" aria-label="Zatwierdź: Maja Zielińska"><svg class="icon"><use href="#i-check"/></svg></button>
            <button class="icon-btn icon-btn--danger" type="button" data-resolve="reject" aria-label="Odrzuć: Maja Zielińska"><svg class="icon"><use href="#i-x"/></svg></button>
          </span>
        </li>
        <li class="row request" data-label="Klucz do biura · Natalia W.">
          <span class="avatar" aria-hidden="true">NW</span>
          <span class="row__main"><span class="row__title">Natalia Wójcik</span><span class="row__meta">Klucz do biura · czeka 4 dni</span></span>
          <span class="row__aside">
            <span class="badge badge--warning">4 dni</span>
            <button class="icon-btn icon-btn--ok" type="button" data-resolve="approve" aria-label="Zatwierdź: Natalia Wójcik"><svg class="icon"><use href="#i-check"/></svg></button>
            <button class="icon-btn icon-btn--danger" type="button" data-resolve="reject" aria-label="Odrzuć: Natalia Wójcik"><svg class="icon"><use href="#i-x"/></svg></button>
          </span>
        </li>
      </ul>
      <div class="card__foot"><a class="link link--accent" href="/admin">Otwórz panel · 7 próśb<svg class="icon"><use href="#i-arrow"/></svg></a></div>
    </section>
  <?php endif; ?>
</div>
