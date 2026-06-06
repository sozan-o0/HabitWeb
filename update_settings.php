<?php
// update_settings.php — saves theme
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.html'); exit; }
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: settings.php'); exit; }
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
  $_SESSION['flash_error'] = 'Session expired. Please try again.';
  header('Location: settings.php'); exit;
}

$user_id = (int)$_SESSION['user_id'];
$theme = $_POST['theme'] ?? 'light';
if (!in_array($theme, ['light','dark'], true)) $theme = 'light';

$stmt = $mysqli->prepare("UPDATE users SET theme=? WHERE id=?");
$stmt->bind_param('si', $theme, $user_id);
$stmt->execute();
$stmt->close();

$_SESSION['user_theme'] = $theme; 
$_SESSION['flash_success'] = 'Theme updated.';
header('Location: settings.php');
exit;
