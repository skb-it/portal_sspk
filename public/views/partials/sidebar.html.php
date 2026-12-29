<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isAdmin = ($_SESSION['user_permission'] ?? '') === 'admin';
$isChairperson = $_SESSION['is_chairperson'] ?? (($_SESSION['user_permission'] ?? '') === 'chairperson');
$roleLabel = match (true) {
    $isAdmin && $isChairperson => 'Admin · Przewodniczący',
    $isChairperson => 'Przewodniczący',
    $isAdmin => 'Komisja Cyfryzacji',
    default => 'Członek SSPK',
};
$userEmail = $_SESSION['user_email'] ?? 'Użytkownik';
$initials = strtoupper(substr($userEmail, 0, 2));
?>
<aside class="sidebar" id="sidebar" aria-label="Nawigacja główna">
  <a class="brand" href="/dashboard">
    <img class="logo logo--light" src="/assets/img/sspk-logo.jpg" width="40" height="40" alt="SSPK">
    <img class="logo logo--dark" src="/assets/img/sspk-logo-dark.png" width="40" height="40" alt="SSPK">
    <span class="brand__text"><span class="brand__name">Portal Samorządowca</span><span class="brand__sub">SSPK</span></span>
  </a>
  <button class="search-trigger" type="button" data-cmdk><svg class="icon"><use href="#i-search"/></svg>Szukaj…<span class="kbd"><span data-mod>⌘</span>K</span></button>

  <nav class="nav">
    <ul class="nav__list">
      <li><a class="nav__link" href="/dashboard" <?= $currentPath === '/dashboard' ? 'aria-current="page"' : '' ?>><svg class="icon"><use href="#i-grid"/></svg>Dashboard</a></li>
      <li><a class="nav__link" href="/calendar" <?= $currentPath === '/calendar' ? 'aria-current="page"' : '' ?>><svg class="icon"><use href="#i-calendar"/></svg>Kalendarz</a></li>
      <li><a class="nav__link" href="/reservations" <?= $currentPath === '/reservations' ? 'aria-current="page"' : '' ?>><svg class="icon"><use href="#i-door"/></svg>Rezerwacje</a></li>
      <li><a class="nav__link" href="/voting" <?= $currentPath === '/voting' ? 'aria-current="page"' : '' ?>><svg class="icon"><use href="#i-vote"/></svg>Głosowania<?php if (!empty($activePoll)): ?><span class="dot dot--success nav__live" title="Trwa głosowanie"></span><?php endif; ?></a></li>
      <li><a class="nav__link" href="#"><svg class="icon"><use href="#i-book"/></svg>Poradniki</a></li>
      <li><a class="nav__link" href="#"><svg class="icon"><use href="#i-file"/></svg>Dokumenty</a></li>
      <li><a class="nav__link" href="#"><svg class="icon"><use href="#i-key"/></svg>Dostępy</a></li>
    </ul>

    <?php if ($isAdmin): ?>
      <div>
        <p class="nav__label"><svg class="icon"><use href="#i-lock"/></svg>Komisja Cyfryzacji</p>
        <ul class="nav__list">
          <li><a class="nav__link" href="/admin" <?= $currentPath === '/admin' ? 'aria-current="page"' : '' ?>><svg class="icon"><use href="#i-shield"/></svg>Prośby o dostęp<span class="count count--alert">7</span></a></li>
        </ul>
      </div>
    <?php endif; ?>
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
        <span class="avatar avatar--md" aria-hidden="true"><?= htmlspecialchars($initials) ?></span>
        <span class="user-menu__text">
          <span class="user-menu__name"><?= htmlspecialchars($userEmail) ?></span>
          <span class="user-menu__role"><?= $roleLabel ?></span>
        </span>
        <svg class="icon faint"><use href="#i-chevron-down"/></svg>
      </summary>
      <div class="popover" role="menu">
        <a class="menu-item" href="#" role="menuitem"><svg class="icon"><use href="#i-user"/></svg>Profil</a>
        <a class="menu-item" href="#" role="menuitem"><svg class="icon"><use href="#i-keyboard"/></svg>Skróty klawiszowe<span class="kbd">?</span></a>
        <div class="menu-sep"></div>
        <a class="menu-item" href="/logout" role="menuitem"><svg class="icon"><use href="#i-logout"/></svg>Wyloguj się</a>
      </div>
    </details>
  </div>
</aside>
<div class="scrim" data-nav-close></div>
