<?php
// time.php: return current server time as JSON.
// The browser can use this to display a live dashboard clock.
header('Content-Type: application/json');
date_default_timezone_set('Europe/Tallinn');
$time = date('H:i:s');
echo json_encode(['time' => $time]);
