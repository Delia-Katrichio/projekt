<?php
// water.php: API endpoint for adding water and reading daily progress.
require_once __DIR__ . '/db.php';

$pdo = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
  $input = json_decode(file_get_contents('php://input'), true);
  $action = $input['action'] ?? '';

  if ($action === 'add' && isset($input['amount'])) {
    $amount = (int)$input['amount'];
    if ($amount > 0) {
      addIntake($pdo, $amount);
    }
  }

  if ($action === 'reset') {
    clearIntake($pdo);
  }
}

header('Content-Type: application/json');
echo json_encode(fetchTodayStats($pdo));
