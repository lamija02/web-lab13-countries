const form = document.querySelector('#search-form');
const input = document.querySelector('#country');
const status = document.querySelector('#status');
const card = document.querySelector('#result');
const number = new Intl.NumberFormat();

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  const name = input.value.trim();
  if (!name) return;
  status.textContent = 'Looking up country…';
  card.hidden = true;
  try {
    const response = await fetch(`/api/country.php?name=${encodeURIComponent(name)}`);
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Could not load this country.');
    card.replaceChildren();
    const heading = document.createElement('div');
    heading.className = 'country-heading';
    if (data.flag) {
      const flag = document.createElement('img');
      flag.src = data.flag; flag.alt = `${data.name} flag`; flag.className = 'flag';
      heading.append(flag);
    }
    const title = document.createElement('h3'); title.textContent = data.name; heading.append(title);
    card.append(heading);
    const facts = [['Capital', data.capital], ['Region', data.region], ['Population', number.format(data.population)]];
    const list = document.createElement('dl');
    for (const [label, value] of facts) {
      const item = document.createElement('div');
      const dt = document.createElement('dt'); dt.textContent = label;
      const dd = document.createElement('dd'); dd.textContent = value;
      item.append(dt, dd); list.append(item);
    }
    card.append(list); card.hidden = false;
    status.textContent = 'Country found.';
  } catch (error) {
    status.textContent = error.message;
  }
});
