<?php
// reset_password.php — shows form if token valid
session_start();
require_once __DIR__ . '/config/db.php';

$token = $_GET['token'] ?? '';
if ($token === '') { echo "Invalid token"; exit; }

// Validate token
$stmt = $mysqli->prepare("SELECT email, expires_at FROM password_resets WHERE token = ? LIMIT 1");
$stmt->bind_param('s', $token);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) { echo "Invalid or used token."; exit; }
if (strtotime($row['expires_at']) < time()) { echo "This reset link has expired."; exit; }

$email = $row['email'];

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="assets/css/login.css">
  <style>.card{max-width:460px;margin:auto;margin-top:120px}</style>
</head>
<body>
<header class="site-header">
  <div class="logo">Habit Tracker</div>
  <nav class="nav">
    <a href="index.html" class="nav-link">Home</a>
    <a href="login.html" class="nav-link">Login</a>
  </nav>
</header>

<main class="hero">
  <form class="card" action="reset_password_submit.php" method="POST" autocomplete="off">
    <h1>Set a new password</h1>
    <p class="sub">for <strong><?php echo htmlspecialchars($email); ?></strong></p>

    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

    <div class="field">
      <label for="password">New Password (min 8 chars)</label>
      <input class="input" id="password" name="password" type="password" minlength="8" required>
    </div>

    <div class="field">
      <label for="password2">Confirm Password</label>
      <input class="input" id="password2" name="password2" type="password" minlength="8" required>
    </div>

    <div class="row">
      <button class="btn" type="submit">Update Password</button>
      <a class="link-btn" href="login.html">Cancel</a>
    </div>
  </form>
</main>
</body>
</html>
