// WaterTrack JavaScript: handle buttons, fetch data, and render UI.
const goalValue = 2000;

const drinkButtons = document.querySelectorAll('[data-amount]');
const resetButton = document.getElementById('reset-btn');
const newQuoteButton = document.getElementById('new-quote-btn');

const drankValue = document.getElementById('drank-value');
const remainingValue = document.getElementById('remaining-value');
const entryCount = document.getElementById('entry-count');
const averageSip = document.getElementById('average-sip');
const goalPercent = document.getElementById('goal-percent');
const progressBar = document.getElementById('progress-bar');
const quoteText = document.getElementById('quote-text');
const quoteAuthor = document.getElementById('quote-author');
const currentTime = document.getElementById('current-time');

function clampPercent(value) {
  return Math.min(100, Math.max(0, value));
}

function renderProgress(data) {
  const drank = data.total || 0;
  const remaining = Math.max(0, goalValue - drank);
  const percent = Math.round((drank / goalValue) * 100);

  drankValue.textContent = `${drank} ml`;
  remainingValue.textContent = `${remaining} ml`;
  entryCount.textContent = data.entries || 0;
  averageSip.textContent = `${Math.round(data.average || 0)} ml`;
  goalPercent.textContent = `${clampPercent(percent)}%`;
  progressBar.style.width = `${clampPercent(percent)}%`;
}

async function fetchProgress() {
  try {
    const response = await fetch('water.php');
    const data = await response.json();
    renderProgress(data);
  } catch (error) {
    console.error('Error loading progress:', error);
  }
}

async function fetchQuote() {
  try {
    const response = await fetch('quotes.php');
    const data = await response.json();
    quoteText.textContent = data.text;
    quoteAuthor.textContent = data.author ? `— ${data.author}` : '';
  } catch (error) {
    console.error('Error loading quote:', error);
    quoteText.textContent = 'Stay hydrated and keep going!';
    quoteAuthor.textContent = '';
  }
}

async function fetchTime() {
  try {
    const response = await fetch('time.php');
    const data = await response.json();
    currentTime.textContent = data.time;
  } catch (error) {
    console.error('Error loading time:', error);
    currentTime.textContent = '--:--:--';
  }
}

async function updateWater(amount) {
  try {
    await fetch('water.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'add', amount })
    });
    await fetchProgress();
  } catch (error) {
    console.error('Error updating water:', error);
  }
}

async function resetWater() {
  try {
    await fetch('water.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'reset' })
    });
    await fetchProgress();
  } catch (error) {
    console.error('Error resetting water:', error);
  }
}

drinkButtons.forEach(button => {
  button.addEventListener('click', () => {
    const amount = Number(button.dataset.amount);
    updateWater(amount);
  });
});

resetButton.addEventListener('click', () => {
  resetWater();
});

newQuoteButton.addEventListener('click', () => {
  fetchQuote();
});

function startClock() {
  fetchTime();
  setInterval(fetchTime, 1000);
}

window.addEventListener('DOMContentLoaded', () => {
  fetchProgress();
  fetchQuote();
  startClock();
});
