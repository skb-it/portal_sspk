<dialog class="cmdk" id="cmdk" aria-label="Paleta poleceń">
  <div class="cmdk__input"><svg class="icon faint"><use href="#i-search"/></svg><input type="text" name="cmdk" placeholder="Szukaj stron i akcji lub zapytaj asystenta…" aria-label="Szukaj"><span class="kbd">Esc</span></div>
  <div class="cmdk__list" role="listbox">
    <p class="menu-label">Asystent</p>
    <a class="menu-item" href="#" data-action="ai"><svg class="icon"><use href="#i-sparkle"/></svg><span data-query>Zapytaj asystenta…</span><span class="kbd"><span data-mod>⌘</span>J</span></a>
    <p class="menu-label">Przejdź do</p>
    <a class="menu-item" href="/dashboard"><svg class="icon"><use href="#i-grid"/></svg>Dashboard</a>
    <a class="menu-item" href="/reservations"><svg class="icon"><use href="#i-door"/></svg>Rezerwacje</a>
    <a class="menu-item" href="/voting"><svg class="icon"><use href="#i-vote"/></svg>Sala głosowań</a>
    <a class="menu-item" href="/admin"><svg class="icon"><use href="#i-shield"/></svg>Prośby o dostęp</a>
    <p class="menu-label">Akcje</p>
    <a class="menu-item" href="/reservations#nowa-rezerwacja"><svg class="icon"><use href="#i-plus"/></svg>Nowa rezerwacja</a>
    <a class="menu-item" href="/logout"><svg class="icon"><use href="#i-logout"/></svg>Wyloguj się</a>
  </div>
  <div class="cmdk__foot"><span><span class="kbd">↑</span><span class="kbd">↓</span>wybierz</span><span><span class="kbd">↵</span>otwórz</span><span><span class="kbd">Esc</span>zamknij</span></div>
</dialog>

<script src="/js/theme.js" defer></script>
<script src="/js/ui.js" defer></script>
<?php if (!empty($pageJs)): ?>
  <script src="/js/<?= htmlspecialchars($pageJs) ?>" defer></script>
<?php endif; ?>
</body>
</html>