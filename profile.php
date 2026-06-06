<?php
// profile.php
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'user')) {
  header('Location: login.html'); exit;
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/ui.php';

$user_id = (int)$_SESSION['user_id'];

// CSRF
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

// Load user
$stmt = $mysqli->prepare("SELECT name, email, avatar FROM users WHERE id=? LIMIT 1");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res  = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

$name   = $user['name']  ?? 'User';
$email  = $user['email'] ?? '';
$avatar = $user['avatar'] ?? '';

$avatarPath = $avatar ? ('image/' . $avatar) : 'image/default_avatar.png';
if (!is_file(__DIR__ . '/' . ($avatar ? ('image/' . $avatar) : 'image/default_avatar.png'))) {
  $avatarPath = 'image/default_avatar.png';
}
$avatarSrc = htmlspecialchars($avatarPath) . '?v=' . time();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Profile — Habit Website</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body class="<?= theme_body_class() ?>">


<?php render_sidebar('profile', ''); ?>

<main class="main">
  <div class="header">
    <h2>My Profile</h2>
  </div>

  <div class="profile-wrap">

    <!-- FLASH MESSAGES -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
      <div class="notice success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
      <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
      <div class="notice error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
      <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Card: Avatar + Basic Info -->
    <section class="card">
      <div class="pad">
        <div class="row top">
          <img class="avatar-xl" src="<?= $avatarSrc ?>" alt="Avatar">

          <form class="stack" action="update_profile.php" method="post" enctype="multipart/form-data" style="flex:1">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

            <label class="label">Change Avatar</label>
            <input class="input" type="file" name="avatar" accept="image/*">

            <label class="label" style="margin-top:10px;">Name</label>
            <input class="input" type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

            <label class="label" style="margin-top:10px;">Email</label>
            <input class="input" type="email" value="<?= htmlspecialchars($email) ?>" disabled>

            <div class="row" style="justify-content:flex-end;margin-top:10px;">
              <button class="btn" type="submit">Save Changes</button>
            </div>
          </form>
        </div>

        <p class="hint">
          Want to change your password? Go to <a href="settings.php">Settings</a>.
        </p>
      </div>
    </section>
  </div>
</main>

<script>
  // Auto-hide notices after 4s
  setTimeout(()=>{ document.querySelectorAll('.notice').forEach(n=>n.remove()); }, 4000);
</script>
</body>
</html>
