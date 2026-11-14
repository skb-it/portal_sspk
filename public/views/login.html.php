<?php
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>

<!doctype html>
<html lang="pl" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $e($pageTitle ?? 'Logowanie') ?> · Portal Samorządowca</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">

  <script>
    (function () {
      const storageKey = 'theme';
      let savedTheme = null;

      try {
        savedTheme = localStorage.getItem(storageKey);
      } catch (e) {
        savedTheme = null;
      }

      const hasSaved = savedTheme === 'light' || savedTheme === 'dark';
      const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

      document.documentElement.dataset.theme = hasSaved
        ? savedTheme
        : (systemDark ? 'dark' : 'light');
    })();
  </script>

  <link rel="stylesheet" href="/css/tokens.css">
  <link rel="stylesheet" href="/css/login.css">
</head>
<body>
  <svg width="0" height="0" class="sr-only" aria-hidden="true">
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-eye-off" viewBox="0 0 24 24"><path d="M10.7 5.1A10.4 10.4 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-2.2 3.2M6.6 6.6A17.6 17.6 0 0 0 2 12s3.6 7 10 7a9.7 9.7 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2M2 2l20 20"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-copy" viewBox="0 0 24 24"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
    <symbol id="i-moon" viewBox="0 0 24 24"><path d="M20.5 14.1A8.5 8.5 0 1 1 9.9 3.5a6.6 6.6 0 0 0 10.6 10.6Z"/></symbol>
    <symbol id="i-monitor" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></symbol>
  </svg>

  <div class="auth">
    <!-- Brand panel: slate in both themes; the arch drawing carries the brand -->
    <aside class="auth__brand" aria-hidden="true">
      <p class="auth__eyebrow">Samorząd Studencki Politechniki Krakowskiej</p>

      <svg class="arch" viewBox="-20 -40 360 580" role="presentation">
        <defs>
          <radialGradient id="arch-glow" cx="50%" cy="38%" r="60%">
            <stop offset="0" stop-color="#4fb3e6" stop-opacity=".5"/>
            <stop offset="1" stop-color="#4fb3e6" stop-opacity="0"/>
          </radialGradient>
        </defs>
        <g class="arch__construct">
          <path d="M-20 262.5H340"/>
          <path d="M160 20A280 280 0 0 1 227.5 -8"/>
          <path d="M160 20A280 280 0 0 0 92.5 -8"/>
          <path d="M300 262.5L160 20"/>
          <path class="arch__cross" d="M14 262.5h12M20 256.5v12M294 262.5h12M300 256.5v12"/>
        </g>
        <path class="arch__glow" d="M38 520V262.5A262 262 0 0 1 160 30.6A262 262 0 0 1 282 262.5V520Z"/>
        <path class="arch__line arch__line--outer" pathLength="1" d="M20 520V262.5A280 280 0 0 1 160 20A280 280 0 0 1 300 262.5V520"/>
        <path class="arch__line arch__line--inner" pathLength="1" d="M38 520V262.5A262 262 0 0 1 160 30.6A262 262 0 0 1 282 262.5V520"/>
        <g class="arch__tracery">
          <path d="M38 262.5H282"/>
          <path d="M110 140V400M160 90V400M210 140V400"/>
        </g>
      </svg>

      <div class="auth__pitch">
        <h2 class="auth__title">Portal Samorządowca</h2>
        <p class="auth__lede">Kalendarz, rezerwacje sal, głosowania i dokumenty samorządu w jednym miejscu.</p>
      </div>
    </aside>

    <main class="auth__main">
      <div class="segmented theme-seg auth__theme" role="group" aria-label="Motyw">
        <span class="segmented__thumb"></span>
        <button class="segmented__opt" type="button" data-theme-set="light" aria-label="Jasny motyw" data-tip="Jasny"><svg class="icon"><use href="#i-sun"/></svg></button>
        <button class="segmented__opt" type="button" data-theme-set="dark" aria-label="Ciemny motyw" data-tip="Ciemny"><svg class="icon"><use href="#i-moon"/></svg></button>
        <button class="segmented__opt" type="button" data-theme-set="system" aria-label="Motyw systemowy" data-tip="Systemowy"><svg class="icon"><use href="#i-monitor"/></svg></button>
      </div>

      <div class="auth__column">
        <img class="auth__logo logo logo--light" src="assets/img/sspk-logo.jpg" width="72" height="72" alt="Samorząd Studencki Politechniki Krakowskiej">
        <img class="auth__logo logo logo--dark" src="assets/img/sspk-logo-dark.png" width="72" height="72" alt="Samorząd Studencki Politechniki Krakowskiej">

        <header class="auth__header">
          <h1>Zaloguj się</h1>
          <p>Portal dla aktywnych członków Samorządu Studenckiego PK.</p>
        </header>

        <form class="auth__form" action="/login" method="post" novalidate>
          <?php if (!empty($error)): ?>
            <div class="form-alert" role="alert">
              <svg class="icon"><use href="#i-alert"/></svg>
              <span><?= $e($error) ?></span>
            </div>
          <?php endif; ?>

          <div class="field">
            <label class="field__label" for="login">E-mail lub login</label>
            <input class="input input--lg" id="login" name="email" type="text" autocomplete="username" placeholder="jan.kowalski" value="<?= $e($email ?? '') ?>" required>
          </div>

          <div class="field">
            <div class="auth__label-row">
              <label class="field__label" for="password">Hasło</label>
              <a class="link" href="#dostep">Nie pamiętasz hasła?</a>
            </div>
            <div class="field__control">
              <input class="input input--lg input--with-action" id="password" name="password" type="password" autocomplete="current-password" required>
              <button class="icon-btn field__suffix" type="button" data-toggle-password="password" aria-label="Pokaż hasło" aria-pressed="false">
                <svg class="icon"><use href="#i-eye"/></svg>
              </button>
            </div>
          </div>

          <label class="check">
            <input type="checkbox" name="remember">
            <span class="check__box"><svg viewBox="0 0 24 24"><path d="M5 12.5 10 17 19 7"/></svg></span>
            <span>Nie wylogowuj mnie na tym urządzeniu</span>
          </label>

          <button class="btn btn--primary btn--lg btn--block" type="submit">Zaloguj się</button>
        </form>

        <!-- One line + disclosure instead of a 6-line card -->
        <details class="access" id="dostep">
          <summary>
            <span>Nie masz konta? Dostęp nadaje <strong>Komisja Cyfryzacji</strong>.</span>
            <svg class="icon"><use href="#i-chevron-down"/></svg>
          </summary>
          <div class="access__body">
            <p>Napisz z adresu uczelnianego i podaj swoją funkcję w samorządzie. Ta sama droga obowiązuje przy resecie hasła.</p>
            <ul class="access__contacts">
              <li>
                <svg class="icon"><use href="#i-mail"/></svg>
                <a class="link link--accent" href="mailto:cyfryzacja@samorzad.pk.edu.pl">cyfryzacja@samorzad.pk.edu.pl</a>
                <button class="btn btn--ghost btn--sm" type="button" data-copy="cyfryzacja@samorzad.pk.edu.pl">
                  <svg class="icon"><use href="#i-copy"/></svg><span data-copy-label aria-live="polite">Kopiuj</span>
                </button>
              </li>
              <li>
                <svg class="icon"><use href="#i-clock"/></svg>
                <span>Dyżur: wt. i czw., 12:00–14:00, biuro SSPK</span>
              </li>
            </ul>
          </div>
        </details>

        <footer class="auth__footer">
          <span>© 2026 Samorząd Studencki PK</span>
          <a class="link" href="#">Polityka prywatności</a>
        </footer>
      </div>
    </main>
  </div>

  <script src="/js/theme.js" defer></script>
</body>
</html>
