<!doctype html>
<html lang="pl" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prośby o dostęp · Portal Samorządowca</title>
  <script src="js/theme-init.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/app.css">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body>
  <svg width="0" height="0" class="sr-only" aria-hidden="true">
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></symbol>
    <symbol id="i-door" viewBox="0 0 24 24"><path d="M3 21h18M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M14 12h.01"/></symbol>
    <symbol id="i-vote" viewBox="0 0 24 24"><path d="m9 12 2 2 4-4"/><path d="M5 7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v12H5z"/><path d="M22 19H2"/></symbol>
    <symbol id="i-book" viewBox="0 0 24 24"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></symbol>
    <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></symbol>
    <symbol id="i-key" viewBox="0 0 24 24"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15.5 7.5l3 3L22 7l-3-3"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></symbol>
    <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
    <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
    <symbol id="i-moon" viewBox="0 0 24 24"><path d="M20.5 14.1A8.5 8.5 0 1 1 9.9 3.5a6.6 6.6 0 0 0 10.6 10.6Z"/></symbol>
    <symbol id="i-monitor" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></symbol>
    <symbol id="i-sparkle" viewBox="0 0 24 24"><path d="M11 3c.4 4 2.1 5.6 6 6-3.9.4-5.6 2-6 6-.4-4-2.1-5.6-6-6 3.9-.4 5.6-2 6-6Z"/><path d="M18.5 14.5c.2 1.7.9 2.4 2.5 2.5-1.6.2-2.3.9-2.5 2.5-.2-1.6-.9-2.3-2.5-2.5 1.6-.1 2.3-.8 2.5-2.5Z"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-left" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
    <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <symbol id="i-sort-up" viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-more" viewBox="0 0 24 24"><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></symbol>
    <symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/></symbol>
    <symbol id="i-printer" viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8" rx="1"/></symbol>
    <symbol id="i-drive" viewBox="0 0 24 24"><path d="M22 12H2M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.8 4H7.2a2 2 0 0 0-1.7 1.1zM6 16h.01M10 16h.01"/></symbol>
    <symbol id="i-palette" viewBox="0 0 24 24"><path d="M12 22a10 10 0 1 1 10-10c0 2.8-2.2 4-4 4h-2a2 2 0 0 0-1.5 3.3c.4.5.5 1 .5 1.4 0 .7-.6 1.3-3 1.3z"/><circle cx="7.5" cy="11.5" r="1"/><circle cx="10.5" cy="7.5" r="1"/><circle cx="15.5" cy="7.5" r="1"/></symbol>
    <symbol id="i-room" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
    <symbol id="i-keyboard" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h.01M10 10h.01M14 10h.01M18 10h.01M7 14h10"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
  </svg>

  <div class="app" data-nav="closed" data-ai="closed">
    <aside class="sidebar" id="sidebar" aria-label="Nawigacja główna">
      <a class="brand" href="dashboard.html">
        <img class="logo logo--light" src="assets/img/sspk-logo.jpg" width="40" height="40" alt="SSPK">
        <img class="logo logo--dark" src="assets/img/sspk-logo-dark.png" width="40" height="40" alt="SSPK">
        <span class="brand__text"><span class="brand__name">Portal Samorządowca</span><span class="brand__sub">SSPK</span></span>
      </a>
      <button class="search-trigger" type="button" data-cmdk><svg class="icon"><use href="#i-search"/></svg>Szukaj…<span class="kbd"><span data-mod>⌘</span>K</span></button>

      <nav class="nav">
        <ul class="nav__list">
          <li><a class="nav__link" href="dashboard.html"><svg class="icon"><use href="#i-grid"/></svg>Dashboard</a></li>
          <li><a class="nav__link" href="#"><svg class="icon"><use href="#i-calendar"/></svg>Kalendarz</a></li>
          <li><a class="nav__link" href="reservations.html"><svg class="icon"><use href="#i-door"/></svg>Rezerwacje</a></li>
          <li><a class="nav__link" href="voting.html"><svg class="icon"><use href="#i-vote"/></svg>Głosowania<span class="dot dot--success nav__live" title="Trwa głosowanie"></span></a></li>
          <li><a class="nav__link" href="#"><svg class="icon"><use href="#i-book"/></svg>Poradniki</a></li>
          <li><a class="nav__link" href="#"><svg class="icon"><use href="#i-file"/></svg>Dokumenty</a></li>
          <li><a class="nav__link" href="#"><svg class="icon"><use href="#i-key"/></svg>Dostępy</a></li>
        </ul>
        <div>
          <p class="nav__label"><svg class="icon"><use href="#i-lock"/></svg>Komisja Cyfryzacji</p>
          <ul class="nav__list">
            <li><a class="nav__link" href="admin.html" aria-current="page"><svg class="icon"><use href="#i-shield"/></svg>Prośby o dostęp<span class="count count--alert" data-pending-count>7</span></a></li>
          </ul>
        </div>
      </nav>

      <div class="sidebar__foot">
        <div class="segmented theme-seg" role="group" aria-label="Motyw">
          <span class="segmented__thumb"></span>
          <button class="segmented__opt" type="button" data-theme-set="light" aria-label="Jasny motyw" data-tip="Jasny"><svg class="icon"><use href="#i-sun"/></svg></button>
          <button class="segmented__opt" type="button" data-theme-set="dark" aria-label="Ciemny motyw" data-tip="Ciemny"><svg class="icon"><use href="#i-moon"/></svg></button>
          <button class="segmented__opt" type="button" data-theme-set="system" aria-label="Motyw systemowy" data-tip="Systemowy"><svg class="icon"><use href="#i-monitor"/></svg></button>
        </div>
        <details class="user-menu">
          <summary>
            <span class="avatar avatar--md" aria-hidden="true">AK</span>
            <span class="user-menu__text"><span class="user-menu__name">Anna Kowalczyk</span><span class="user-menu__role">Komisja Cyfryzacji</span></span>
            <svg class="icon faint"><use href="#i-chevron-down"/></svg>
          </summary>
          <div class="popover" role="menu">
            <a class="menu-item" href="#" role="menuitem"><svg class="icon"><use href="#i-user"/></svg>Profil</a>
            <a class="menu-item" href="#" role="menuitem"><svg class="icon"><use href="#i-keyboard"/></svg>Skróty klawiszowe<span class="kbd">?</span></a>
            <div class="menu-sep"></div>
            <a class="menu-item" href="login.html" role="menuitem"><svg class="icon"><use href="#i-logout"/></svg>Wyloguj się</a>
          </div>
        </details>
      </div>
    </aside>

    <div class="scrim" data-nav-close></div>

    <main class="main">
      <div class="topbar">
        <button class="icon-btn" type="button" data-nav-open aria-controls="sidebar" aria-expanded="false" aria-label="Otwórz menu"><svg class="icon"><use href="#i-menu"/></svg></button>
        <img class="logo logo--light" src="assets/img/sspk-logo.jpg" width="28" height="28" alt="">
        <img class="logo logo--dark" src="assets/img/sspk-logo-dark.png" width="28" height="28" alt="">
        <span class="topbar__title">Prośby o dostęp</span>
        <button class="icon-btn" type="button" data-ai-toggle aria-label="Asystent AI"><svg class="icon"><use href="#i-sparkle"/></svg></button>
      </div>

      <header class="page-head">
        <div>
          <p class="page-head__eyebrow"><svg class="icon"><use href="#i-lock"/></svg>Komisja Cyfryzacji</p>
          <h1>Prośby o dostęp</h1>
        </div>
        <div class="page-head__actions">
          <button class="btn btn--ghost" type="button" data-open-tagging><svg class="icon"><use href="#i-sparkle"/></svg>Otaguj oczekujące</button>
          <a class="btn btn--ghost" href="#"><svg class="icon"><use href="#i-history"/></svg>Historia</a>
          <button class="btn btn--ghost" type="button" data-ai-toggle aria-expanded="false" aria-label="Asystent AI" data-tip="Asystent" data-kbd="⌘J"><svg class="icon"><use href="#i-sparkle"/></svg></button>
        </div>
      </header>

      <div class="tabbar" role="tablist" aria-label="Status próśb">
        <button class="tabbar__tab" role="tab" aria-selected="true" data-view="pending">Oczekujące <span class="count" data-count="pending">7</span></button>
        <button class="tabbar__tab" role="tab" aria-selected="false" data-view="approved">Zatwierdzone <span class="count" data-count="approved">128</span></button>
        <button class="tabbar__tab" role="tab" aria-selected="false" data-view="rejected">Odrzucone <span class="count" data-count="rejected">9</span></button>
        <button class="tabbar__tab" role="tab" aria-selected="false" data-view="all">Wszystkie</button>
      </div>

      <div class="table-toolbar">
        <div class="filters">
          <details class="filter" data-popover>
            <summary class="pill" data-resource-pill>Zasób <span class="pill__value">Wszystkie</span><svg class="icon"><use href="#i-chevron-down"/></svg></summary>
            <div class="popover filter__menu">
              <p class="menu-label">Zasób</p>
              <label class="menu-item check"><input type="checkbox" name="resource[]" value="Klucz do biura"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span>Klucz do biura</label>
              <label class="menu-item check"><input type="checkbox" name="resource[]" value="Drukarka Wi-Fi"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span>Drukarka Wi-Fi</label>
              <label class="menu-item check"><input type="checkbox" name="resource[]" value="Konto Canva Pro"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span>Konto Canva Pro</label>
              <label class="menu-item check"><input type="checkbox" name="resource[]" value="Dysk Google SSPK"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span>Dysk Google SSPK</label>
              <label class="menu-item check"><input type="checkbox" name="resource[]" value="Sala konferencyjna"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span>Sala konferencyjna</label>
            </div>
          </details>
          <button class="pill" type="button">Złożono <span class="pill__value">Dowolnie</span><svg class="icon"><use href="#i-chevron-down"/></svg></button>
          <button class="pill pill--dashed" type="button"><svg class="icon"><use href="#i-plus"/></svg>Filtr</button>
        </div>
        <div class="field__control table-search">
          <svg class="icon field__icon"><use href="#i-search"/></svg>
          <input class="input input--with-icon" type="search" name="q" placeholder="Szukaj osoby lub zasobu" aria-label="Szukaj osoby lub zasobu" data-search>
          <span class="kbd field__suffix">/</span>
        </div>
      </div>

      <section class="card table-card" aria-label="Lista próśb o dostęp">
        <table class="table">
          <thead>
            <tr>
              <th class="col-check"><label class="check"><input type="checkbox" name="select_all" data-select-all aria-label="Zaznacz wszystkie"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></th>
              <th>Osoba</th>
              <th>Zasób</th>
              <th>Uzasadnienie</th>
              <th>Kategoria</th>
              <th>Status</th>
              <th class="col-date" aria-sort="ascending"><button class="th-sort" type="button" data-sort>Złożono<svg class="icon"><use href="#i-sort-up"/></svg></button></th>
              <th class="col-actions"><span class="sr-only">Akcje</span></th>
            </tr>
          </thead>
          <!-- Default sort: oldest first — the longest wait is always on top -->
          <tbody data-rows>
            <tr data-name="Piotr Mazur" data-role="Komisja Sportu" data-resource="Drukarka Wi-Fi" data-date="21 paź, 08:15" data-ts="2026-10-21T08:15" data-ago="5 dni temu" data-days="5" data-history="Brak innych dostępów" data-why="Uzasadnienie dotyczy plakatów na turniej sportowy — podobnie jak 3 zatwierdzone prośby w tym semestrze.">
              <td class="col-check"><label class="check"><input type="checkbox" name="selected[]" aria-label="Zaznacz: Piotr Mazur"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></td>
              <td><div class="cell-person"><span class="avatar" aria-hidden="true">PM</span><span class="cell-person__name">Piotr Mazur</span><span class="cell-person__role">Komisja Sportu</span></div></td>
              <td><div class="cell-res"><svg class="icon"><use href="#i-printer"/></svg>Drukarka Wi-Fi</div></td>
              <td class="col-reason"><span class="truncate">Plakaty na międzywydziałowy turniej siatkówki.</span></td>
              <td><button class="ai-chip" type="button" data-tag="Wydarzenie"><svg class="icon"><use href="#i-sparkle"/></svg>Wydarzenie</button></td>
              <td><span class="badge badge--warning badge--dot" data-status>Oczekuje · 5 dni</span></td>
              <td class="col-date"><time datetime="2026-10-21T08:15" title="5 dni temu">21 paź, 08:15</time></td>
              <td class="col-actions"></td>
            </tr>
            <tr data-name="Natalia Wójcik" data-role="Zarząd SSPK" data-resource="Klucz do biura" data-date="22 paź, 11:40" data-ago="4 dni temu" data-days="4" data-history="Drukarka Wi-Fi · od 10.2025|Dysk Google SSPK · od 10.2025" data-why="Zastępstwo czasowe w Zarządzie; zwykle zatwierdzane z datą wygaśnięcia.">
              <td class="col-check"><label class="check"><input type="checkbox" name="selected[]" aria-label="Zaznacz: Natalia Wójcik"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></td>
              <td><div class="cell-person"><span class="avatar" aria-hidden="true">NW</span><span class="cell-person__name">Natalia Wójcik</span><span class="cell-person__role">Zarząd SSPK</span></div></td>
              <td><div class="cell-res"><svg class="icon"><use href="#i-key"/></svg>Klucz do biura</div></td>
              <td class="col-reason"><span class="truncate">Zastępstwo za skarbnika do końca listopada.</span></td>
              <td><button class="ai-chip" type="button" data-tag="Zastępstwo"><svg class="icon"><use href="#i-sparkle"/></svg>Zastępstwo</button></td>
              <td><span class="badge badge--warning badge--dot" data-status>Oczekuje · 4 dni</span></td>
              <td class="col-date"><time datetime="2026-10-22T11:40" title="4 dni temu">22 paź, 11:40</time></td>
              <td class="col-actions"></td>
            </tr>
            <tr data-name="Jakub Nowicki" data-role="Komisja Cyfryzacji" data-resource="Dysk Google SSPK" data-date="24 paź, 15:02" data-ago="2 dni temu" data-days="2" data-history="Brak innych dostępów" data-why="Nowy członek komisji prosi o dokumentację — typowy pierwszy dostęp.">
              <td class="col-check"><label class="check"><input type="checkbox" name="selected[]" aria-label="Zaznacz: Jakub Nowicki"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></td>
              <td><div class="cell-person"><span class="avatar" aria-hidden="true">JN</span><span class="cell-person__name">Jakub Nowicki</span><span class="cell-person__role">Komisja Cyfryzacji</span></div></td>
              <td><div class="cell-res"><svg class="icon"><use href="#i-drive"/></svg>Dysk Google SSPK</div></td>
              <td class="col-reason"><span class="truncate">Dołączyłem do komisji, potrzebuję dokumentacji technicznej portalu.</span></td>
              <td><button class="ai-chip" type="button" data-tag="Nowy członek"><svg class="icon"><use href="#i-sparkle"/></svg>Nowy członek</button></td>
              <td><span class="badge badge--dot" data-status>Oczekuje</span></td>
              <td class="col-date"><time datetime="2026-10-24T15:02" title="2 dni temu">24 paź, 15:02</time></td>
              <td class="col-actions"></td>
            </tr>
            <tr data-name="Zofia Kamińska" data-role="Komisja ds. Domów Studenckich" data-resource="Sala konferencyjna" data-date="25 paź, 10:20" data-ago="wczoraj" data-days="1" data-history="Klucz do biura · od 02.2026" data-why="Stałe dyżury komisji — kategoria przyjęta przez Annę K.">
              <td class="col-check"><label class="check"><input type="checkbox" name="selected[]" aria-label="Zaznacz: Zofia Kamińska"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></td>
              <td><div class="cell-person"><span class="avatar" aria-hidden="true">ZK</span><span class="cell-person__name">Zofia Kamińska</span><span class="cell-person__role">Komisja ds. Domów Studenckich</span></div></td>
              <td><div class="cell-res"><svg class="icon"><use href="#i-room"/></svg>Sala konferencyjna</div></td>
              <td class="col-reason"><span class="truncate">Cotygodniowe dyżury komisji w czwartki od 16:00 do końca semestru.</span></td>
              <td><button class="ai-chip is-accepted" type="button" data-tag="Dyżury"><svg class="icon"><use href="#i-sparkle"/></svg>Dyżury</button></td>
              <td><span class="badge badge--dot" data-status>Oczekuje</span></td>
              <td class="col-date"><time datetime="2026-10-25T10:20" title="wczoraj">25 paź, 10:20</time></td>
              <td class="col-actions"></td>
            </tr>
            <tr data-name="Tomasz Lewandowski" data-role="Rada Wydziału" data-resource="Drukarka Wi-Fi" data-date="25 paź, 18:47" data-ago="wczoraj" data-days="1" data-history="Brak innych dostępów" data-why="Druk dokumentów organów samorządu — kategoria administracyjna.">
              <td class="col-check"><label class="check"><input type="checkbox" name="selected[]" aria-label="Zaznacz: Tomasz Lewandowski"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></td>
              <td><div class="cell-person"><span class="avatar" aria-hidden="true">TL</span><span class="cell-person__name">Tomasz Lewandowski</span><span class="cell-person__role">Rada Wydziału</span></div></td>
              <td><div class="cell-res"><svg class="icon"><use href="#i-printer"/></svg>Drukarka Wi-Fi</div></td>
              <td class="col-reason"><span class="truncate">Drukowanie list obecności i protokołów z posiedzeń rady wydziału.</span></td>
              <td><button class="ai-chip" type="button" data-tag="Administracja"><svg class="icon"><use href="#i-sparkle"/></svg>Administracja</button></td>
              <td><span class="badge badge--dot" data-status>Oczekuje</span></td>
              <td class="col-date"><time datetime="2026-10-25T18:47" title="wczoraj">25 paź, 18:47</time></td>
              <td class="col-actions"></td>
            </tr>
            <tr data-name="Maja Zielińska" data-role="Komisja Promocji" data-resource="Konto Canva Pro" data-date="26 paź, 09:05" data-ago="5 godz. temu" data-days="0" data-history="Dysk Google SSPK · od 10.2025" data-why="Grafiki promocyjne na Juwenalia — kategoria promocji.">
              <td class="col-check"><label class="check"><input type="checkbox" name="selected[]" aria-label="Zaznacz: Maja Zielińska"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></td>
              <td><div class="cell-person"><span class="avatar" aria-hidden="true">MZ</span><span class="cell-person__name">Maja Zielińska</span><span class="cell-person__role">Komisja Promocji</span></div></td>
              <td><div class="cell-res"><svg class="icon"><use href="#i-palette"/></svg>Konto Canva Pro</div></td>
              <td class="col-reason"><span class="truncate">Przygotowuję grafiki na Juwenalia 2027 i posty na profil samorządu.</span></td>
              <td><button class="ai-chip" type="button" data-tag="Promocja"><svg class="icon"><use href="#i-sparkle"/></svg>Promocja</button></td>
              <td><span class="badge badge--dot" data-status>Oczekuje</span></td>
              <td class="col-date"><time datetime="2026-10-26T09:05" title="5 godz. temu">26 paź, 09:05</time></td>
              <td class="col-actions"></td>
            </tr>
            <tr data-name="Kacper Wiśniewski" data-role="Komisja Kultury" data-resource="Klucz do biura" data-date="26 paź, 12:10" data-ago="2 godz. temu" data-days="0" data-history="Drukarka Wi-Fi · od 03.2026" data-why="Wspomina koncert charytatywny i sprzęt nagłośnieniowy — kategoria wydarzenia.">
              <td class="col-check"><label class="check"><input type="checkbox" name="selected[]" aria-label="Zaznacz: Kacper Wiśniewski"><span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span></label></td>
              <td><div class="cell-person"><span class="avatar" aria-hidden="true">KW</span><span class="cell-person__name">Kacper Wiśniewski</span><span class="cell-person__role">Komisja Kultury</span></div></td>
              <td><div class="cell-res"><svg class="icon"><use href="#i-key"/></svg>Klucz do biura</div></td>
              <td class="col-reason"><span class="truncate">Przenoszę sprzęt nagłośnieniowy na próby koncertu charytatywnego.</span></td>
              <td><button class="ai-chip" type="button" data-tag="Wydarzenie"><svg class="icon"><use href="#i-sparkle"/></svg>Wydarzenie</button></td>
              <td><span class="badge badge--dot" data-status>Oczekuje</span></td>
              <td class="col-date"><time datetime="2026-10-26T12:10" title="2 godz. temu">26 paź, 12:10</time></td>
              <td class="col-actions"></td>
            </tr>
          </tbody>
        </table>

        <div class="empty" data-empty hidden>
          <svg class="empty__arch" viewBox="0 0 120 150" aria-hidden="true">
            <path d="M10 150V80A100 100 0 0 1 60 6A100 100 0 0 1 110 80V150"/>
            <path class="thin" d="M20 150V80A90 90 0 0 1 60 16A90 90 0 0 1 100 80V150"/>
            <path class="tick" d="m45 104 11 11 20-24"/>
          </svg>
          <h2>Wszystko rozpatrzone</h2>
          <p>Nowe prośby pojawią się tutaj i w sekcji „Wymaga Twojej uwagi”.</p>
        </div>

        <footer class="table-foot">
          <span data-range>1–7 z 7</span>
          <span class="table-foot__keys"><span class="kbd">J</span><span class="kbd">K</span> wiersz <span class="kbd">X</span> zaznacz <span class="kbd">A</span> zatwierdź <span class="kbd">R</span> odrzuć <span class="kbd">↵</span> szczegóły</span>
          <span class="table-foot__pages">
            <button class="icon-btn" type="button" disabled aria-label="Poprzednia strona"><svg class="icon"><use href="#i-left"/></svg></button>
            <button class="icon-btn" type="button" disabled aria-label="Następna strona"><svg class="icon"><use href="#i-chevron"/></svg></button>
          </span>
        </footer>
      </section>
    </main>

    <aside class="ai-panel" aria-label="Asystent AI">
      <div class="ai-panel__head">
        <h2><svg class="icon ai-glyph"><use href="#i-sparkle"/></svg>Asystent</h2>
        <span class="badge">Podgląd</span>
        <span class="ai-status"><span class="dot dot--success"></span>Lokalnie · llama3.1:8b</span>
        <button class="icon-btn" type="button" data-ai-close aria-label="Zamknij asystenta"><svg class="icon"><use href="#i-x"/></svg></button>
      </div>
      <p class="ai-panel__context">Kontekst: <strong>Prośby o dostęp (7)</strong></p>
      <div class="ai-panel__body">
        <div class="ai-suggest">
          <button type="button">Streść oczekujące prośby</button>
          <button type="button">Które czekają ponad 3 dni?</button>
          <button type="button">Kto prosi o klucz drugi raz?</button>
        </div>
        <div class="ai-msg ai-msg--user">Streść oczekujące prośby</div>
        <div class="ai-msg ai-msg--bot">
          <p>7 próśb, najstarsza z 21 października:</p>
          <ul>
            <li>2 dotyczą klucza do biura (zastępstwo, wydarzenie).<span class="ai-cite">NW</span><span class="ai-cite">KW</span></li>
            <li>2 dotyczą drukarki, obie na dokumenty i plakaty.<span class="ai-cite">PM</span><span class="ai-cite">TL</span></li>
            <li>Najdłużej czeka Piotr Mazur — 5 dni.<span class="ai-cite">PM</span></li>
          </ul>
        </div>
      </div>
      <div class="ai-panel__composer">
        <div class="ai-composer">
          <textarea name="ai_prompt" rows="2" placeholder="Zapytaj o prośby i dostępy…" aria-label="Pytanie do asystenta"></textarea>
          <button class="btn btn--primary btn--sm" type="button" data-ai-send aria-label="Wyślij"><svg class="icon"><use href="#i-send"/></svg></button>
        </div>
        <p class="ai-note"><svg class="icon"><use href="#i-lock"/></svg>Sugestie, nie decyzje. Działa lokalnie.</p>
      </div>
    </aside>
  </div>

  <!-- Floating bulk bar -->
  <div class="action-bar" data-bulkbar role="toolbar" aria-label="Akcje dla zaznaczonych">
    <span class="action-bar__count"><span data-selected-count>0</span> zaznaczone</span>
    <button class="btn btn--primary" type="button" data-bulk="approve"><svg class="icon"><use href="#i-check"/></svg>Zatwierdź</button>
    <button class="btn" type="button" data-bulk="reject"><svg class="icon"><use href="#i-x"/></svg>Odrzuć…</button>
    <span class="action-bar__sep"></span>
    <button class="btn" type="button" data-bulk="tag"><svg class="icon"><use href="#i-sparkle"/></svg>Otaguj</button>
    <button class="btn" type="button" data-bulk="clear" aria-label="Wyczyść zaznaczenie"><span class="kbd">Esc</span><svg class="icon action-bar__x"><use href="#i-x"/></svg></button>
  </div>

  <!-- Details sheet -->
  <dialog class="sheet" id="request-sheet" aria-labelledby="sheet-name">
    <header class="sheet__head">
      <div class="sheet__person">
        <span class="avatar avatar--lg" data-f="initials" aria-hidden="true"></span>
        <div><h2 id="sheet-name" data-f="name"></h2><p data-f="role"></p></div>
      </div>
      <div class="sheet__head-actions">
        <span class="badge badge--dot" data-f="status"></span>
        <button class="icon-btn" type="button" data-close aria-label="Zamknij"><svg class="icon"><use href="#i-x"/></svg></button>
      </div>
    </header>
    <div class="sheet__body">
      <section class="sheet__section">
        <dl class="dl">
          <dt>Zasób</dt><dd data-f="resource"></dd>
          <dt>Złożono</dt><dd data-f="date"></dd>
          <dt>Uzasadnienie</dt><dd data-f="reason"></dd>
        </dl>
      </section>
      <section class="sheet__section">
        <h3>Obecne dostępy</h3>
        <ul class="history" data-f="history"></ul>
      </section>
      <section class="sheet__section">
        <div class="ai-block">
          <p class="ai-block__head"><svg class="icon ai-glyph"><use href="#i-sparkle"/></svg>Sugestia asystenta<span class="ai-status"><span class="dot dot--success"></span>Lokalnie</span></p>
          <p>Kategoria: <strong data-f="tag"></strong></p>
          <p class="muted" data-f="why"></p>
          <div class="ai-block__actions">
            <button class="btn btn--secondary btn--sm" type="button" data-accept-tag>Przyjmij kategorię</button>
            <span class="ai-note">Sugestia, nie decyzja.</span>
          </div>
        </div>
      </section>
    </div>
    <footer class="sheet__foot">
      <span class="faint sheet__keys"><span class="kbd">J</span><span class="kbd">K</span> poprzednia / następna</span>
      <button class="btn btn--danger" type="button" data-sheet-act="reject">Odrzuć…</button>
      <button class="btn btn--primary" type="button" data-sheet-act="approve">Zatwierdź<span class="kbd">A</span></button>
    </footer>
  </dialog>

  <!-- Reject with reason (row, sheet and bulk) -->
  <dialog class="dialog" id="reject-dialog" aria-labelledby="reject-title">
    <form method="dialog" data-reject-form>
      <div class="dialog__head">
        <h2 id="reject-title" data-reject-title>Odrzuć prośbę</h2>
        <p>Osoba dostanie e-mail z powodem odrzucenia.</p>
      </div>
      <div class="dialog__body">
        <div class="field">
          <label class="field__label" for="reject-reason">Powód</label>
          <select class="input" id="reject-reason" required>
            <option value="">Wybierz powód…</option>
            <option>Brak wystarczającego uzasadnienia</option>
            <option>Zasób niedostępny w tym terminie</option>
            <option>Funkcja w samorządzie nie obejmuje tego zasobu</option>
            <option>Inny powód</option>
          </select>
        </div>
        <div class="field">
          <label class="field__label" for="reject-note">Wiadomość <span class="field__hint">(opcjonalnie)</span></label>
          <textarea class="input" id="reject-note" rows="3" placeholder="np. Złóż prośbę ponownie z datą wydarzenia."></textarea>
        </div>
      </div>
      <div class="dialog__foot">
        <button class="btn btn--ghost" type="button" value="cancel" data-dialog-cancel>Anuluj</button>
        <button class="btn btn--danger-solid" type="submit" value="confirm">Odrzuć</button>
      </div>
    </form>
  </dialog>

  <!-- AI tagging review -->
  <dialog class="dialog dialog--wide" id="tag-dialog" aria-labelledby="tag-title">
    <form method="dialog" data-tag-form>
      <div class="dialog__head">
        <h2 id="tag-title"><svg class="icon ai-glyph"><use href="#i-sparkle"/></svg> Proponowane kategorie</h2>
        <p>Asystent zaproponował kategorie dla oczekujących próśb. Nic nie zostanie zmienione bez Twojej akceptacji.</p>
      </div>
      <div class="dialog__body">
        <ul class="tag-review" data-tag-list></ul>
      </div>
      <div class="dialog__foot">
        <span class="ai-note tag-review__note">Lokalnie · llama3.1:8b</span>
        <button class="btn btn--ghost" type="button" data-dialog-cancel>Anuluj</button>
        <button class="btn btn--primary" type="submit" data-tag-apply>Zastosuj</button>
      </div>
    </form>
  </dialog>

  <dialog class="cmdk" id="cmdk" aria-label="Paleta poleceń">
    <div class="cmdk__input"><svg class="icon faint"><use href="#i-search"/></svg><input type="text" name="cmdk" placeholder="Szukaj stron i akcji lub zapytaj asystenta…" aria-label="Szukaj"><span class="kbd">Esc</span></div>
    <div class="cmdk__list" role="listbox">
      <p class="menu-label">Asystent</p>
      <a class="menu-item" href="#" data-action="ai"><svg class="icon"><use href="#i-sparkle"/></svg><span data-query>Zapytaj asystenta…</span><span class="kbd"><span data-mod>⌘</span>J</span></a>
      <p class="menu-label">Przejdź do</p>
      <a class="menu-item" href="dashboard.html"><svg class="icon"><use href="#i-grid"/></svg>Dashboard</a>
      <a class="menu-item" href="reservations.html"><svg class="icon"><use href="#i-door"/></svg>Rezerwacje</a>
      <a class="menu-item" href="voting.html"><svg class="icon"><use href="#i-vote"/></svg>Sala głosowań</a>
      <a class="menu-item" href="admin.html"><svg class="icon"><use href="#i-shield"/></svg>Prośby o dostęp</a>
      <p class="menu-label">Akcje</p>
      <a class="menu-item" href="reservations.html#nowa-rezerwacja"><svg class="icon"><use href="#i-plus"/></svg>Nowa rezerwacja</a>
      <a class="menu-item" href="login.html"><svg class="icon"><use href="#i-logout"/></svg>Wyloguj się</a>
    </div>
    <div class="cmdk__foot"><span><span class="kbd">↑</span><span class="kbd">↓</span>wybierz</span><span><span class="kbd">↵</span>otwórz</span><span><span class="kbd">Esc</span>zamknij</span></div>
  </dialog>

  <script src="js/ui.js" defer></script>
  <script src="js/admin.js" defer></script>
</body>
</html>
