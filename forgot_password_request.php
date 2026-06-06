<?php
// forgot_password_request.php
session_start();
require_once __DIR__ . '/config/db.php';

function finish_to_login($msg) {
  echo "<script>alert(".json_encode($msg)."); window.location.href='login.html';</script>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: forgot_password.php'); exit;
}

// CSRF (required for both Settings and Login flows)
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
  // If coming from settings, go back there; otherwise back to login.
  if (($_POST['return'] ?? '') === 'settings') {
    $_SESSION['flash_error'] = 'Session expired. Please try again.';
    header('Location: settings.php');
  } else {
    finish_to_login('Session expired. Please try again.');
  }
  exit;
}

// Identify where this came from:
$returnToSettings = (($_POST['return'] ?? '') === 'settings');

// Resolve email:
// 1) Posted email (from public form) OR
// 2) Session email (if triggered from Settings and field was empty)
$email = trim($_POST['email'] ?? '');
if ($email === '' && $returnToSettings && !empty($_SESSION['user_email'])) {
  $email = $_SESSION['user_email'];
}

if ($email === '') {
  if ($returnToSettings) {
    $_SESSION['flash_error'] = 'No email available.';
    header('Location: settings.php');
  } else {
    finish_to_login('Please enter your email.');
  }
  exit;
}

// Check if email exists & active (avoid leaking info)
$stmt = $mysqli->prepare("SELECT email FROM users WHERE email = ? AND status = 'active' LIMIT 1");
if (!$stmt) {
  if ($returnToSettings) {
    $_SESSION['flash_error'] = 'Server error.';
    header('Location: settings.php');
  } else {
    finish_to_login('Server error.');
  }
  exit;
}
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
$userExists = (bool)$res->fetch_assoc();
$stmt->close();

// If not exist, still pretend success
if (!$userExists) {
  if ($returnToSettings) {
    $_SESSION['flash_success'] = 'If the email exists, a reset link has been generated.';
    header('Location: settings.php');
  } else {
    finish_to_login('If the email exists, a reset link has been generated.');
  }
  exit;
}

// Create a secure token (email-based flow)
$token = bin2hex(random_bytes(32)); // 64 hex chars
$expires_at = date('Y-m-d H:i:s', time() + 15*60); // 15 minutes

// Delete old tokens for this email
$del = $mysqli->prepare("DELETE FROM password_resets WHERE email = ?");
if ($del) {
  $del->bind_param('s', $email);
  $del->execute();
  $del->close();
}

// Insert new token
$ins = $mysqli->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
if (!$ins) {
  if ($returnToSettings) {
    $_SESSION['flash_error'] = 'Server error.';
    header('Location: settings.php');
  } else {
    finish_to_login('Server error.');
  }
  exit;
}
$ins->bind_param('sss', $email, $token, $expires_at);
$ins->execute();
$ins->close();

// Build the reset link (works on WAMP subfolder)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'];
$base   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\'); // e.g. /habitapp_web
$resetLink = $scheme . '://' . $host . $base . '/reset_password.php?token=' . urlencode($token);

// If request came from Settings → send the link back to Settings via session
if ($returnToSettings) {
  $_SESSION['reset_link'] = $resetLink;
  $_SESSION['flash_success'] = 'Reset link generated. Copy it below.';
  header('Location: settings.php');
  exit;
}

// Else (from public login page) — render a small page with the link (your old behavior)
echo "
<!DOCTYPE html>
<html>
<head>
<title>Password Reset Link</title>
<style>
body { font-family: Arial; background: #f7f7ff; padding: 50px; text-align: center; }
.box { background:white; padding:25px; border-radius:10px; display:inline-block; box-shadow:0 5px 20px rgba(0,0,0,0.15); }
a { color:#6a00b9; font-size:18px; }
</style>
</head>
<body>
<div class='box'>
<h2>✅ Reset Link Generated</h2>
<p>Click this link to reset your password:</p>
<p><a href='$resetLink'>$resetLink</a></p>
<p><small>This link expires in 15 minutes.</small></p>
<br>
<a href='login.html'>Back to Login</a>
</div>
</body>
</html>
";
exit;
