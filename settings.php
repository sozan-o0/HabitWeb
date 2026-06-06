<?php
// settings.php — User settings (password, forgot link, delete account, theme)
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.html'); exit; }

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/ui.php';

// CSRF
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

$user_id = (int)$_SESSION['user_id'];

// Load user basic info + theme
// Make sure your users table has a 'theme' column (ENUM('light','dark') DEFAULT 'light').
$stmt = $mysqli->prepare("SELECT name, email, avatar, theme FROM users WHERE id=? LIMIT 1");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

$name   = $user['name']   ?? 'User';
$email  = $user['email']  ?? '';
$avatar = $user['avatar'] ?? '';
$theme  = $user['theme']  ?? 'light'; // fallback

// Apply theme to <body> via class
$bodyClass = $theme === 'dark' ? 'theme-dark' : 'theme-light';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Settings — Habit Website</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <link rel="stylesheet" href="assets/css/settings.css">
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">

<!-- Sidebar -->
<?php render_sidebar('settings'); ?>


<!-- Main -->
<main class="main">
  <div class="header">
    <h2>Settings</h2>
  </div>

  <!-- FLASH MESSAGES -->
  <?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="notice success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
    <?php unset($_SESSION['flash_success']); ?>
  <?php endif; ?>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="notice error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
    <?php unset($_SESSION['flash_error']); ?>
  <?php endif; ?>

  <div class="settings-wrap">

    <!-- Theme -->
    <section class="card section">
      <div class="pad">
        <h3 class="sec-title">Appearance</h3>
        <form class="form-row" method="post" action="update_settings.php">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <div class="radio-group">
            <label class="radio">
              <input type="radio" name="theme" value="light" <?= $theme==='light'?'checked':''; ?>> Light
            </label>
            <label class="radio">
              <input type="radio" name="theme" value="dark" <?= $theme==='dark'?'checked':''; ?>> Dark
            </label>
          </div>
          <button class="btn" type="submit">Save Theme</button>
        </form>
      </div>
    </section>

    <!-- Change Password -->
    <section class="card section">
      <div class="pad">
        <h3 class="sec-title">Change Password</h3>
        <form method="post" action="change_password.php" class="stack">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

          <label class="label">Current Password</label>
          <input class="input" type="password" name="current_password" required>

          <label class="label">New Password</label>
          <input class="input" type="password" name="new_password" minlength="8" required>

          <label class="label">Confirm New Password</label>
          <input class="input" type="password" name="confirm_password" minlength="8" required>

          <div class="row" style="justify-content:flex-end">
            <button class="btn" type="submit">Update Password</button>
          </div>
        </form>
      </div>
    </section>

    <!-- Forgot Password (reuse login flow; show link here) -->
    <section class="card section">
      <div class="pad">
        <h3 class="sec-title">Forgot Password</h3>
        <p class="note">Generate a one-time reset link for your account. The link will appear below.</p>
        <form method="post" action="forgot_password_request.php" class="row">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['user_email'] ?? $email) ?>">
          <input type="hidden" name="return" value="settings">
          <button class="btn" type="submit">Generate Reset Link</button>
        </form>

        <?php if (!empty($_SESSION['reset_link'])): ?>
          <div class="copy-wrap">
            <label class="label">Your reset link</label>
            <input class="copy-field" type="text" readonly value="<?= htmlspecialchars($_SESSION['reset_link']) ?>">
          </div>
          <?php unset($_SESSION['reset_link']); ?>
        <?php endif; ?>
      </div>
    </section>

    <!-- Delete Account (hide for admin) -->
    <?php if (($_SESSION['user_type'] ?? 'user') !== 'admin'): ?>
    <section class="card section">
      <div class="pad">
        <h3 class="sec-title danger">Delete Account</h3>
        <p class="notice warn">This will permanently delete your account and all your habits.</p>
        <form method="post" action="delete_account.php" class="form-row" style="flex-wrap:wrap">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <div>
            <label class="label">Confirm with Password</label>
            <input class="input" type="password" name="current_password" required>
          </div>
          <div style="margin-left:auto">
            <button class="btn danger" type="submit">Delete Account</button>
          </div>
        </form>
      </div>
    </section>
    <?php endif; ?>

  </div>
</main>
</body>
</html>
