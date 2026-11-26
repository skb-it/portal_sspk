document.addEventListener('DOMContentLoaded', () => {
  const app = document.querySelector('.app');
  const cmdk = document.getElementById('cmdk');

  // Mobile nav
  document.querySelectorAll('[data-nav-open]').forEach((btn) => {
    btn.addEventListener('click', () => { if (app) app.dataset.nav = 'open'; });
  });
  document.querySelectorAll('[data-nav-close]').forEach((el) => {
    el.addEventListener('click', () => { if (app) app.dataset.nav = 'closed'; });
  });

  // AI panel
  document.querySelectorAll('[data-ai-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!app) return;
      app.dataset.ai = app.dataset.ai === 'open' ? 'closed' : 'open';
    });
  });
  document.querySelectorAll('[data-ai-close]').forEach((btn) => {
    btn.addEventListener('click', () => { if (app) app.dataset.ai = 'closed'; });
  });

  // Command palette (Ctrl+K / Cmd+K)
  document.querySelectorAll('[data-cmdk]').forEach((btn) => {
    btn.addEventListener('click', () => cmdk?.showModal());
  });

  document.addEventListener('keydown', (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      cmdk?.open ? cmdk.close() : cmdk?.showModal();
    }
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'j') {
      e.preventDefault();
      if (app) app.dataset.ai = app.dataset.ai === 'open' ? 'closed' : 'open';
    }
  });
});