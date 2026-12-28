const eventDialog = document.querySelector('#event-details');
const detailActions = eventDialog.querySelector('form[method="dialog"]');
const deleteButton = eventDialog.querySelector('[data-delete]');
const deleteForm = eventDialog.querySelector('#event-delete');

if (deleteForm) {
  deleteButton.addEventListener('click', () => {
    detailActions.hidden = true;
    deleteForm.hidden = false;
    deleteForm.querySelector('[data-back]').focus();
  });
  deleteForm.querySelector('[data-back]').addEventListener('click', () => {
    deleteForm.hidden = true;
    detailActions.hidden = false;
    deleteButton.focus();
  });
}

document.querySelector('.calendar__grid').addEventListener('click', (click) => {
  const button = click.target.closest('.calendar__event');
  if (!button) return;

  eventDialog.querySelector('h2').textContent = button.querySelector('span').textContent;
  for (const field of eventDialog.querySelectorAll('[data-detail]')) {
    field.textContent = button.dataset[field.dataset.detail];
  }
  if (deleteForm) {
    detailActions.hidden = false;
    deleteForm.hidden = true;
    deleteButton.hidden = !button.dataset.deleteUrl;
    deleteForm.action = button.dataset.deleteUrl || '';
  }
  eventDialog.showModal();
});

const editor = document.querySelector('#event-editor');
if (editor) {
  const form = editor.querySelector('form');
  const start = form.elements.starts_at;
  const end = form.elements.ends_at;
  let endEdited = editor.open;

  document.querySelectorAll('[data-add-event]').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      form.elements.title.value = '';
      form.elements.location.value = '';
      form.elements.category.selectedIndex = 0;
      start.value = button.dataset.addEvent + 'T17:00';
      end.value = button.dataset.addEvent + 'T18:00';
      endEdited = false;
      end.setCustomValidity('');
      form.querySelector('[role="alert"]')?.remove();
      editor.showModal();
    });
  });

  editor.querySelector('[data-cancel]').addEventListener('click', (event) => {
    event.preventDefault();
    editor.close();
  });
  if (editor.open) {
    editor.close();
    editor.showModal();
  }

  start.addEventListener('change', () => {
    if (start.value && !endEdited) {
      end.valueAsNumber = start.valueAsNumber + 60 * 60 * 1000;
    }
  });
  end.addEventListener('input', () => { endEdited = true; });
  form.addEventListener('input', () => end.setCustomValidity(''));
  form.addEventListener('submit', (event) => {
    if (end.valueAsNumber <= start.valueAsNumber) {
      event.preventDefault();
      end.setCustomValidity('Zakończenie musi być późniejsze niż rozpoczęcie.');
      end.reportValidity();
    }
  });
}
