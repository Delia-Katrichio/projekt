<?php
// db.php: SQLite helper functions for WaterTrack.

define('DB_PATH', __DIR__ . '/watertrack.sqlite');

function getDatabase() {
  // Create the SQLite file if it does not exist.
  $firstCreate = !file_exists(DB_PATH);
  $pdo = new PDO('sqlite:' . DB_PATH);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  if ($firstCreate) {
    initializeDatabase($pdo);
  }

  return $pdo;
}

function initializeDatabase(PDO $pdo) {
  $createTable = "
    CREATE TABLE IF NOT EXISTS intake (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      amount INTEGER NOT NULL,
      created_at TEXT NOT NULL
    );
  ";
  $pdo->exec($createTable);
}

function addIntake(PDO $pdo, int $amount) {
  $statement = $pdo->prepare('INSERT INTO intake (amount, created_at) VALUES (:amount, :created_at)');
  $statement->execute([
    ':amount' => $amount,
    ':created_at' => date('Y-m-d H:i:s')
  ]);
}

function clearIntake(PDO $pdo) {
  $today = date('Y-m-d');
  $statement = $pdo->prepare('DELETE FROM intake WHERE date(created_at) = :today');
  $statement->execute([':today' => $today]);
}

function fetchTodayStats(PDO $pdo) {
  $today = date('Y-m-d');
  $statement = $pdo->prepare('SELECT amount FROM intake WHERE date(created_at) = :today');
  $statement->execute([':today' => $today]);
  $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

  $total = 0;
  $entries = count($rows);
  foreach ($rows as $row) {
    $total += (int)$row['amount'];
  }

  $average = $entries ? round($total / $entries) : 0;
  return [
    'total' => $total,
    'entries' => $entries,
    'average' => $average
  ];
}
