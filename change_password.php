<?php
// change_password.php — used from Settings page
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.html'); exit; }
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: settings.php'); exit; }
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
  $_SESSION['flash_error'] = 'Session expired. Please try again.';
  header('Location: settings.php'); exit;
}

$user_id = (int)$_SESSION['user_id'];

// Accept either naming (old or new forms)
$old = $_POST['old_password']     ?? $_POST['current_password'] ?? '';
$new = $_POST['new_password']     ?? '';
$cfm = $_POST['confirm_password'] ?? '';

if ($old === '' || $new === '' || $cfm === '') {
  $_SESSION['flash_error'] = 'Please fill all password fields.';
  header('Location: settings.php'); exit;
}
if ($new !== $cfm) {
  $_SESSION['flash_error'] = 'New passwords do not match!';
  header('Location: settings.php'); exit;
}
if (strlen($new) < 8) {
  $_SESSION['flash_error'] = 'New password must be at least 8 characters.';
  header('Location: settings.php'); exit;
}

// Load current hash
$stmt = $mysqli->prepare("SELECT password_hash FROM users WHERE id=? LIMIT 1");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) {
  $_SESSION['flash_error'] = 'User not found.';
  header('Location: settings.php'); exit;
}
if (!password_verify($old, $row['password_hash'])) {
  $_SESSION['flash_error'] = 'Current password is incorrect!';
  header('Location: settings.php'); exit;
}

$newHash = password_hash($new, PASSWORD_DEFAULT);
$upd = $mysqli->prepare("UPDATE users SET password_hash=? WHERE id=?");
$upd->bind_param('si', $newHash, $user_id);
$upd->execute();
$upd->close();

$_SESSION['flash_success'] = 'Password changed successfully!';
header('Location: settings.php');
exit;
