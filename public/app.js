const form = document.querySelector('#search-form');
const input = document.querySelector('#country');
const yearInput = document.querySelector('#year');
const status = document.querySelector('#status');
const card = document.querySelector('#result');
const number = new Intl.NumberFormat();
yearInput.value = new Date().getFullYear();

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  const country = input.value.trim().toUpperCase();
  const year = yearInput.value;
  if (!country || !year) return;
  status.textContent = 'Looking up country…';
  card.hidden = true;
  try {
    const response = await fetch(`/api/holidays.php?country=${encodeURIComponent(country)}&year=${encodeURIComponent(year)}`);
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Could not load this country.');
    card.replaceChildren();
    const heading = document.createElement('div');
    heading.className = 'country-heading';
    const title = document.createElement('h3'); title.textContent = `${data.countryCode} · ${data.year}`; heading.append(title);
    card.append(heading);
    const summary = document.createElement('p'); summary.className = 'holiday-count';
    summary.textContent = `${number.format(data.count)} public holidays`;
    card.append(summary);
    const list = document.createElement('ul'); list.className = 'holiday-list';
    for (const holiday of data.holidays) {
      const item = document.createElement('li');
      const date = document.createElement('time'); date.dateTime = holiday.date;
      date.textContent = new Date(`${holiday.date}T12:00:00`).toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
      const detail = document.createElement('div');
      const local = document.createElement('strong'); local.textContent = holiday.localName || holiday.name;
      const english = document.createElement('span'); english.textContent = holiday.name;
      detail.append(local, english); item.append(date, detail);
      if (holiday.global) { const tag = document.createElement('small'); tag.textContent = 'Nationwide'; item.append(tag); }
      list.append(item);
    }
    if (!data.count) { const empty = document.createElement('p'); empty.textContent = 'No public holidays found for this year.'; card.append(empty); }
    else card.append(list);
    card.hidden = false;
    status.textContent = 'Holiday calendar loaded.';
  } catch (error) {
    status.textContent = error.message;
  }
});
