<?php
// delete_account.php — permanently deletes a non-admin account + data
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.html'); exit; }
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: settings.php'); exit; }
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
  $_SESSION['flash_error'] = 'Session expired. Please try again.';
  header('Location: settings.php'); exit;
}

$user_id = (int)$_SESSION['user_id'];
$user_type = $_SESSION['user_type'] ?? 'user';
if ($user_type === 'admin') {
  $_SESSION['flash_error'] = 'Admin accounts cannot be deleted.';
  header('Location: settings.php'); exit;
}

$current_password = $_POST['current_password'] ?? '';
if ($current_password === '') {
  $_SESSION['flash_error'] = 'Please enter your password to confirm.';
  header('Location: settings.php'); exit;
}

// 1) Verify password
$stmt = $mysqli->prepare("SELECT password_hash FROM users WHERE id=? LIMIT 1");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row || !password_verify($current_password, $row['password_hash'])) {
  $_SESSION['flash_error'] = 'Password is incorrect.';
  header('Location: settings.php'); exit;
}

// 2) Delete user data (habits etc.)
$delHabits = $mysqli->prepare("DELETE FROM habits WHERE user_id=?");
$delHabits->bind_param('i', $user_id);
$delHabits->execute();
$delHabits->close();

// 3) Delete password reset tokens for this user’s email
$selEmail = $mysqli->prepare("SELECT email FROM users WHERE id=? LIMIT 1");
$selEmail->bind_param('i', $user_id);
$selEmail->execute();
$r = $selEmail->get_result();
$u = $r->fetch_assoc();
$selEmail->close();

if ($u && !empty($u['email'])) {
  $delTokens = $mysqli->prepare("DELETE FROM password_resets WHERE email=?");
  $delTokens->bind_param('s', $u['email']);
  $delTokens->execute();
  $delTokens->close();
}

// 4) Delete the user record
$delUser = $mysqli->prepare("DELETE FROM users WHERE id=? LIMIT 1");
$delUser->bind_param('i', $user_id);
$delUser->execute();
$delUser->close();

// 5) Logout and send home
session_unset();
session_destroy();

echo "<script>alert('Your account has been deleted.'); window.location.href='index.html';</script>";
exit;
