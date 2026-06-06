<?php
// reset_password_submit.php — handles password update and consumes token
session_start();
require_once __DIR__ . '/config/db.php';

function back_to_login($msg){
  echo "<script>alert(".json_encode($msg)."); window.location.href='login.html';</script>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.html'); exit;
}

if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
  back_to_login('Session expired. Please try again.');
}

$token = $_POST['token'] ?? '';
$pass1 = $_POST['password'] ?? '';
$pass2 = $_POST['password2'] ?? '';

if ($token === '' || $pass1 === '' || $pass2 === '') back_to_login("Please fill all fields.");
if ($pass1 !== $pass2) back_to_login("Passwords do not match.");
if (strlen($pass1) < 8) back_to_login("Password must be at least 8 characters.");

// Find token
$stmt = $mysqli->prepare("SELECT email, expires_at FROM password_resets WHERE token = ? LIMIT 1");
$stmt->bind_param('s', $token);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) back_to_login("Invalid or used token.");
if (strtotime($row['expires_at']) < time()) back_to_login("This reset link has expired.");

$email = $row['email'];

// Update user password
$newHash = password_hash($pass1, PASSWORD_DEFAULT);
$u = $mysqli->prepare("UPDATE users SET password_hash = ? WHERE email = ? LIMIT 1");
$u->bind_param('ss', $newHash, $email);
$u->execute();
$u->close();

// Invalidate the token
$d = $mysqli->prepare("DELETE FROM password_resets WHERE token = ? LIMIT 1");
$d->bind_param('s', $token);
$d->execute();
$d->close();

back_to_login("Password updated successfully! Please login with your new password.");
