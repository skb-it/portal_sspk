const schedule = document.querySelector('.reservations');
const days = [...schedule.querySelectorAll('.week-day')];
const sheet = document.querySelector('#booking-sheet');
const details = document.querySelector('#booking-details');
const bookingForm = document.querySelector('#booking-form');
const fields = bookingForm.elements;
const rooms = [...bookingForm.querySelectorAll('[name="room"]')];
const times = [...fields.start.options].map(option => option.value);
const filters = [...schedule.querySelectorAll('[data-filter]')];
let roomFilter = '';
let selectedDay = schedule.dataset.selected;

function pickDay(date) {
  selectedDay = date;
  for (const button of schedule.querySelectorAll('[data-pick]')) {
    button.setAttribute('aria-pressed', button.dataset.pick === date);
  }
  for (const day of days) day.classList.toggle('picked', day.dataset.day === date);
}

schedule.querySelectorAll('[data-pick]').forEach(button => {
  button.addEventListener('click', () => pickDay(button.dataset.pick));
});

// Współbieżne rezerwacje różnych sal dzielą szerokość kolumny dnia.
function layoutDay(day) {
  let group = [];
  let until = '';
  let lanes = [];
  function fitGroup() {
    for (const card of group) card.style.setProperty('--lanes', lanes.length);
  }
  for (const card of day.querySelectorAll('.booking')) {
    const { room, start, end } = card.dataset;
    card.hidden = Boolean(roomFilter && roomFilter !== room);
    if (card.hidden) continue;
    if (start >= until) {
      fitGroup();
      group = [];
      lanes = [];
    }
    let lane = lanes.findIndex(finish => finish <= start);
    if (lane < 0) lane = lanes.length;
    lanes[lane] = end;
    group.push(card);
    until = end > until ? end : until;
    card.style.setProperty('--lane', lane);
    card.style.setProperty('--offset', times.indexOf(start));
    const length = times.indexOf(end) - times.indexOf(start);
    card.style.setProperty('--length', length);
    card.classList.toggle('compact', length === 1);
  }
  fitGroup();
}

days.forEach(layoutDay);
for (const filter of filters) {
  filter.addEventListener('click', () => {
    roomFilter = filter.dataset.filter;
    filters.forEach(button => button.setAttribute('aria-pressed', button === filter));
    days.forEach(layoutDay);
  });
}

function occupiedRooms(day, start, end) {
  const taken = new Set();
  for (const card of day.querySelectorAll('.booking')) {
    if (card.dataset.start < end && card.dataset.end > start) taken.add(card.dataset.room);
  }
  return taken;
}

function updateAvailability(chooseFree = false) {
  const day = days.find(column => column.dataset.day === fields.day.value);
  if (!day) return;
  const slots = [...day.querySelectorAll('.slot')];
  [...fields.start.options].forEach((option, i) => { option.disabled = !slots[i] || slots[i].disabled; });
  if (fields.start.selectedOptions[0]?.disabled) {
    fields.start.selectedIndex = slots.findIndex(slot => !slot.disabled);
  }
  const start = fields.start.value;
  for (const option of fields.end.options) option.disabled = option.value <= start;
  if (fields.end.value <= start) fields.end.selectedIndex = Math.min(fields.start.selectedIndex + 2, times.length - 1);

  const taken = occupiedRooms(day, start, fields.end.value);
  for (const room of rooms) {
    room.disabled = taken.has(room.value);
    room.closest('label').querySelector('[data-state]').textContent = room.disabled ? 'Zajęta' : 'Wolna';
  }
  if (chooseFree && !roomFilter) {
    const free = rooms.find(room => !room.disabled);
    if (free) free.checked = true;
  }
  const selected = rooms.find(room => room.checked);
  const warning = bookingForm.querySelector('[data-conflict]');
  let message = '';
  if (!start) message = 'Wybierz dzień z dostępnymi godzinami.';
  else if (rooms.every(room => room.disabled)) message = 'Wszystkie sale są zajęte. Zmień godziny.';
  else if (!selected || selected.disabled) message = 'Wybierz wolną salę lub zmień godziny.';
  else if (Number(fields.people.value) > Number(selected.dataset.capacity)) {
    message = 'W tej sali mieści się maksymalnie ' + selected.dataset.capacity + ' osób.';
  }
  warning.hidden = !message;
  warning.textContent = message;
  bookingForm.querySelector('[type="submit"]').disabled = Boolean(message);
}

function openBooking(day, from, to) {
  bookingForm.reset();
  fields.purpose.value = '';
  fields.notes.value = '';
  fields.people.value = '1';
  bookingForm.querySelector('[role="alert"]')?.remove();
  fields.day.value = day.dataset.day;
  fields.start.selectedIndex = from;
  fields.end.selectedIndex = Math.min(to, times.length - 1);
  rooms.forEach(room => { room.checked = room.value === roomFilter; });
  updateAvailability(true);
  sheet.showModal();
}

function newBooking() {
  const preferred = days.find(day => day.dataset.day === selectedDay);
  for (const day of new Set([preferred, ...days])) {
    const slots = [...day.querySelectorAll('.slot')];
    for (const length of [2, 1]) {
      const first = slots.findIndex((slot, i) => {
        if (slot.disabled || !times[i + length]) return false;
        const taken = occupiedRooms(day, times[i], times[i + length]);
        return roomFilter ? !taken.has(roomFilter) : taken.size < rooms.length;
      });
      if (first >= 0) {
        openBooking(day, first, first + length);
        return;
      }
    }
  }
  const fallback = days.find(day => day.querySelector('.slot:enabled'));
  if (fallback) openBooking(fallback, 0, 2);
}

schedule.querySelector('[data-new-booking]')?.addEventListener('click', newBooking);
for (const button of schedule.querySelectorAll('[data-close]')) {
  button.addEventListener('click', () => button.closest('dialog').close());
}
bookingForm.addEventListener('input', event => {
  bookingForm.querySelector('[role="alert"]')?.remove();
  if (event.target === fields.start) {
    fields.end.selectedIndex = Math.min(fields.start.selectedIndex + 2, times.length - 1);
  }
  updateAvailability();
});

for (const day of days) {
  const slots = [...day.querySelectorAll('.slot')];
  let anchor = null;
  let last = null;
  function clearRange() {
    slots.forEach(slot => slot.classList.remove('in-range'));
    anchor = null;
  }
  day.addEventListener('pointerdown', event => {
    if (event.pointerType !== 'mouse' || event.button !== 0 || !event.target.matches('.slot:enabled')) return;
    anchor = last = slots.indexOf(event.target);
    day.setPointerCapture(event.pointerId);
  });
  day.addEventListener('pointermove', event => {
    if (anchor === null) return;
    const rect = day.getBoundingClientRect();
    const index = Math.floor((event.clientY - rect.top) / rect.height * slots.length);
    if (!slots[index] || slots[index].disabled || index === last) return;
    last = index;
    slots.forEach((slot, i) => slot.classList.toggle('in-range', i >= Math.min(anchor, last) && i <= Math.max(anchor, last)));
  });
  day.addEventListener('pointerup', () => {
    if (anchor === null) return;
    const from = Math.min(anchor, last);
    const to = Math.max(anchor, last) + 1;
    clearRange();
    openBooking(day, from, to);
  });
  day.addEventListener('lostpointercapture', clearRange);
  day.addEventListener('click', event => {
    if (!sheet.open && event.target.matches('.slot:enabled')) {
      const index = slots.indexOf(event.target);
      openBooking(day, index, index + 1);
    }
  });
}

const cancelForm = details.querySelector('form');
cancelForm.addEventListener('submit', event => {
  if (!window.confirm('Anulować rezerwację i zwolnić termin?')) event.preventDefault();
});
for (const card of schedule.querySelectorAll('.booking')) {
  card.addEventListener('click', () => {
    const data = card.dataset;
    const day = card.closest('.week-day').dataset.day.split('-').reverse().join('.');
    details.querySelector('h2').textContent = card.querySelector('strong').textContent;
    details.querySelector('[data-place]').textContent = card.lastElementChild.textContent;
    details.querySelector('[data-period]').textContent = day + ' · ' + data.start + '–' + data.end;
    details.querySelector('[data-count]').textContent = 'Liczba osób: ' + data.people;
    details.querySelector('[data-notes]').textContent = data.notes;
    cancelForm.hidden = !data.cancelUrl;
    cancelForm.action = data.cancelUrl || '';
    details.showModal();
  });
}

function openFromShortcut() {
  if (location.hash !== '#nowa-rezerwacja') return;
  document.querySelector('#cmdk')?.close();
  if (!sheet.open) newBooking();
  history.replaceState(null, '', location.pathname + location.search);
}
window.addEventListener('hashchange', openFromShortcut);
if (sheet.open) {
  sheet.close();
  updateAvailability();
  sheet.showModal();
} else {
  openFromShortcut();
}
