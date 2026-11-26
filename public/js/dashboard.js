document.addEventListener('DOMContentLoaded', () => {
  // Voting PIN validation
  const pinForm = document.querySelector('.pin');
  const pinInput = document.getElementById('pin');
  const pinError = document.getElementById('pin-error');

  pinForm?.addEventListener('submit', (e) => {
    const val = (pinInput?.value || '').trim();
    if (!/^\d{6}$/.test(val)) {
      e.preventDefault();
      if (pinError) pinError.hidden = false;
      pinInput?.focus();
    }
  });

  // Live task progress counter
  const taskList = document.querySelector('[data-tasks]');
  const taskCount = document.querySelector('[data-task-count]');
  const progressBar = document.querySelector('.progress > span');

  taskList?.addEventListener('change', () => {
    const all = taskList.querySelectorAll('input[type="checkbox"]');
    const done = taskList.querySelectorAll('input[type="checkbox"]:checked');
    if (taskCount) taskCount.textContent = `${done.length} z ${all.length}`;
    if (progressBar) progressBar.style.setProperty('--value', `${Math.round((done.length / all.length) * 100)}%`);
  });

  // Access request quick action
  document.querySelectorAll('[data-request-access]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const status = btn.parentElement?.querySelector('[data-status]');
      if (status) {
        status.textContent = 'Oczekuje';
        status.className = 'badge badge--warning badge--dot';
      }
      btn.remove();
    });
  });

  // Admin approve/reject quick action
  document.querySelectorAll('[data-resolve]').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('.row')?.remove();
    });
  });
});