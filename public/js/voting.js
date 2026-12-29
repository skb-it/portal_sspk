const room = document.querySelector('[data-room]');
const timer = document.querySelector('[data-seconds]');
const attendance = room.querySelector('[data-quorum]');
const badge = attendance.querySelector('[data-badge]');
const meter = attendance.querySelector('[data-meter]');
const ballot = room.querySelector('.ballot');
const connection = room.querySelector('[data-connection]');
let deadline = Date.now() + Number(timer.dataset.seconds) * 1000;
let submitting = false;

if (ballot) {
  const options = [...ballot.querySelectorAll('input[type="radio"]')];
  const submit = ballot.querySelector('button');
  function selectOption() {
    const option = options.find(input => input.checked);
    submit.disabled = !option;
    if (option) {
      ballot.querySelector('[data-selection]').textContent = 'Twój wybór — ' + option.closest('label').textContent.trim();
    }
  }
  selectOption();
  ballot.addEventListener('change', selectOption);
  document.addEventListener('keydown', event => {
    if (event.altKey || event.ctrlKey || event.metaKey || event.repeat) return;
    if (['1', '2', '3'].includes(event.key)) {
      const input = options[Number(event.key) - 1];
      input.focus();
      input.click();
    }
  });
  document.querySelector('[data-leave]').addEventListener('click', event => {
    if (!confirm('Nie oddano głosu. Opuścić salę?')) event.preventDefault();
  });
  ballot.addEventListener('submit', event => {
    if (submitting) return event.preventDefault();
    submitting = true;
    submit.disabled = true;
  });
}

room.querySelector('[data-close]')?.addEventListener('submit', event => {
  if (!confirm('Zakończyć głosowanie i opublikować wyniki?')) event.preventDefault();
});

function tick() {
  const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
  const parts = [Math.floor(seconds / 60) % 60, seconds % 60];
  if (seconds >= 3600) parts.unshift(Math.floor(seconds / 3600));
  timer.textContent = parts.map(part => String(part).padStart(2, '0')).join(':');
  if (seconds === 0 && !submitting) {
    clearInterval(clock);
    location.replace(room.dataset.room);
  }
}

async function refresh() {
  try {
    const response = await fetch(room.dataset.room + '/status', {cache: 'no-store'});
    if (response.redirected) return location.replace(response.url);
    if (!response.ok) throw new Error();
    const status = await response.json();
    if (!status.active || (status.voted && ballot)) {
      if (!submitting) location.replace(room.dataset.room);
      return;
    }
    deadline = Date.now() + Number(status.seconds) * 1000;
    const quorum = status.present >= Number(attendance.dataset.quorum);
    badge.textContent = quorum ? 'Kworum' : 'Brak kworum';
    badge.className = 'badge ' + (quorum ? 'badge--success' : 'badge--warning');
    attendance.querySelector('[data-present]').textContent = status.present;
    attendance.querySelector('[data-arc]').setAttribute('stroke-dasharray', status.present + ' ' + attendance.dataset.eligible);
    attendance.querySelector('[data-cast]').textContent = status.total + ' / ' + status.present;
    meter.max = status.present;
    meter.value = status.total;
    connection.hidden = true;
  } catch {
    connection.hidden = false;
  }
  setTimeout(refresh, 4000);
}

const clock = setInterval(tick, 1000);
tick();
setTimeout(refresh, 4000);
window.addEventListener('pageshow', event => {
  if (event.persisted) location.reload();
});
