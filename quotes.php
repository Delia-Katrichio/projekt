<?php
// quotes.php: return a random motivational quote as JSON.
$quotes = [
  [
    'text' => 'Every sip is a step toward a healthier day.',
    'author' => 'WaterTrack'
  ],
  [
    'text' => 'Hydration helps your focus, energy, and mood.',
    'author' => 'Daily Wellness'
  ],
  [
    'text' => 'Small habits create big changes over time.',
    'author' => 'Self Care'
  ],
  [
    'text' => 'Drink water first, win the day next.',
    'author' => 'Morning Routine'
  ],
  [
    'text' => 'A healthy body starts with a simple glass of water.',
    'author' => 'Wellness Tip'
  ]
];

$quote = $quotes[array_rand($quotes)];

header('Content-Type: application/json');
echo json_encode($quote);
