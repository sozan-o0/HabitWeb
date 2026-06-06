<?php
// login.php — MySQLi + password_verify + role redirect + status check
session_start();
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.html');
  exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  echo "<script>alert('Please enter email and password.'); window.location.href='login.html';</script>";
  exit;
}

// Fetch user by email (NOTE: now selecting avatar too)
$stmt = $mysqli->prepare("SELECT id, name, email, password_hash, user_type, status, avatar FROM users WHERE email = ? LIMIT 1");
if (!$stmt) {
  echo "<script>alert('Server error.'); window.location.href='login.html';</script>";
  exit;
}
$stmt->bind_param('s', $email);
$stmt->execute();
$res  = $stmt->get_result();
$user = $res->fetch_assoc();

// Validate credentials + status
if ($user && $user['status'] === 'active' && password_verify($password, $user['password_hash'])) {
  // Regenerate session id for security
  session_regenerate_id(true);

  // Core identity
  $_SESSION['user_id']    = (int)$user['id'];
  $_SESSION['user_name']  = $user['name'] ?? 'User';
  $_SESSION['user_email'] = $user['email'];
  $_SESSION['user_type']  = $user['user_type']; // 'admin' or 'user'
  $_SESSION['user_theme']= $user['theme'] ?? 'light';


  // ✅ Avatar for sidebar + cache-bust so it updates immediately
  $_SESSION['user_avatar'] = $user['avatar'] ?: null; // filename or null
  $_SESSION['avatar_ver']  = time();


  // Save last login time/IP (for admin view)
$ip  = $_SERVER['REMOTE_ADDR'] ?? null;
$now = date('Y-m-d H:i:s');

$upd = $mysqli->prepare("UPDATE users SET last_login_at=?, last_login_ip=? WHERE id=?");
$uid = (int)$_SESSION['user_id'];
$upd->bind_param('ssi', $now, $ip, $uid);
$upd->execute();
$upd->close();

  // Redirect by role
  if ($user['user_type'] === 'admin') {
    header('Location: admin_dashboard.php');
  } else {
    header('Location: user_dashboard.php');
  }
  exit;
}

// If here, invalid credentials OR blocked
$msg = ($user && $user['status'] !== 'active')
  ? 'Your account is blocked. Please contact support.'
  : 'Incorrect email or password.';

echo "<script>alert(".json_encode($msg)."); window.location.href='login.html';</script>";
exit;
