<?php
// WaterTrack is a beginner-friendly water intake tracker.
// The front-end is simple HTML and JavaScript; backend requests go to PHP endpoints.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WaterTrack | Daily Water Intake Tracker</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="background-drops">
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
    <span class="drop">💧</span>
  </div>
  <main class="app-shell">
    <header class="hero-card">
      <div>
        <p class="eyebrow">WaterTrack 💧</p>
        <h1>Drink more water. Track your progress.</h1>
        <p class="intro">Simple daily tracking for students and everyday users. Stay refreshed with easy logging, live time, and motivation.</p>
      </div>
      <div class="time-card">
        <span class="time-label">Local server time</span>
        <strong id="current-time">--:--:--</strong>
      </div>
    </header>

    <section class="grid-layout">
      <section class="card progress-card">
        <div class="card-head">
          <div>
            <p class="eyebrow">Daily goal</p>
            <h2>Water progress</h2>
          </div>
          <span id="goal-value">2000 ml</span>
        </div>

        <div class="progress-status">
          <div class="progress-details">
            <div>
              <p class="label">Drank</p>
              <strong id="drank-value">0 ml</strong>
            </div>
            <div>
              <p class="label">Remaining</p>
              <strong id="remaining-value">2000 ml</strong>
            </div>
          </div>

          <div class="progress-bar-shell" aria-label="Water intake progress">
            <div class="progress-bar" id="progress-bar"></div>
          </div>
        </div>

        <div class="button-row">
          <button class="btn btn-primary" data-amount="250">+250 ml</button>
          <button class="btn btn-primary" data-amount="500">+500 ml</button>
          <button class="btn btn-secondary" id="reset-btn">Reset progress</button>
        </div>
      </section>

      <section class="card stats-card">
        <div class="card-head">
          <div>
            <p class="eyebrow">Daily statistics</p>
            <h2>Today at a glance</h2>
          </div>
        </div>
        <ul class="stats-list">
          <li>
            <span>Entries</span>
            <strong id="entry-count">0</strong>
          </li>
          <li>
            <span>Average sip</span>
            <strong id="average-sip">0 ml</strong>
          </li>
          <li>
            <span>Goal progress</span>
            <strong id="goal-percent">0%</strong>
          </li>
        </ul>
      </section>

      <section class="card quote-card">
        <div class="card-head">
          <div>
            <p class="eyebrow">Motivation</p>
            <h2>Today’s quote</h2>
          </div>
        </div>
        <blockquote id="quote-text">Loading a fresh quote...</blockquote>
        <p class="quote-author" id="quote-author"></p>
        <button class="btn btn-tertiary" id="new-quote-btn">New quote</button>
      </section>
    </section>
  </main>

  <script src="script.js"></script>
</body>
</html>
