const eventDialog = document.querySelector('.calendar__dialog');

document.querySelector('.calendar__grid').addEventListener('click', (click) => {
  const button = click.target.closest('.calendar__event');
  if (!button) return;

  eventDialog.querySelector('h2').textContent = button.querySelector('span').textContent;
  for (const field of eventDialog.querySelectorAll('[data-detail]')) {
    field.textContent = button.dataset[field.dataset.detail];
  }
  eventDialog.showModal();
});
