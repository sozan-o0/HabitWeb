<?php
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'user')) {
  header('Location: login.html'); exit;
}
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: user_dashboard.php'); exit; }
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { die('Invalid CSRF token'); }

$user_id = (int)$_SESSION['user_id'];
$date    = $_POST['date'] ?? date('Y-m-d');
$good    = trim($_POST['good_habit'] ?? '');
$bad     = trim($_POST['bad_habit']  ?? '');

if ($good === '' && $bad === '') {
  header('Location: user_dashboard.php?date=' . urlencode($date)); exit;
}

$stmt = $mysqli->prepare("INSERT INTO habits (user_id, type, title, date) VALUES (?, ?, ?, ?)");

if ($good !== '') {
  $type = 'good'; $title = $good;
  $stmt->bind_param('isss', $user_id, $type, $title, $date); $stmt->execute();
}
if ($bad !== '') {
  $type = 'bad';  $title = $bad;
  $stmt->bind_param('isss', $user_id, $type, $title, $date); $stmt->execute();
}

$stmt->close();
header('Location: user_dashboard.php?date=' . urlencode($date));
exit;
