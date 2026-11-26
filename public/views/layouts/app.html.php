<?php require __DIR__ . '/../partials/head.html.php'; ?>
<?php require __DIR__ . '/../partials/icons.html.php'; ?>

<div class="app" data-nav="closed" data-ai="closed">
  <?php require __DIR__ . '/../partials/sidebar.html.php'; ?>

  <main class="main">
    <div class="topbar">
      <button class="icon-btn" type="button" data-nav-open aria-controls="sidebar" aria-expanded="false" aria-label="Otwórz menu"><svg class="icon"><use href="#i-menu"/></svg></button>
      <img class="logo logo--light" src="/assets/img/sspk-logo.jpg" width="28" height="28" alt="">
      <img class="logo logo--dark" src="/assets/img/sspk-logo-dark.png" width="28" height="28" alt="">
      <span class="topbar__title"><?= htmlspecialchars($pageTitle ?? 'Portal Samorządowca') ?></span>
      <button class="icon-btn" type="button" data-ai-toggle aria-label="Asystent AI"><svg class="icon"><use href="#i-sparkle"/></svg></button>
    </div>

    <?= $content ?>
  </main>

  <?php require __DIR__ . '/../partials/ai-panel.html.php'; ?>
</div>

<?php require __DIR__ . '/../partials/command.html.php'; ?>