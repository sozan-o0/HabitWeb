<?php
// forgot_password.php — public page used from the Login screen
session_start();
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="assets/css/login.css">
  <style>.card{max-width:460px;margin:auto;margin-top:120px}</style>
</head>
<body>
<header class="site-header">
  <div class="logo">Habit Tracker</div>
  <nav class="nav">
    <a href="index.html" class="nav-link">Home</a>
    <a href="signup.html" class="nav-link">Sign Up</a>
    <a href="login.html" class="nav-btn">Login</a>
  </nav>
</header>

<main class="hero">
  <form class="card" action="forgot_password_request.php" method="POST" autocomplete="off">
    <h1>Forgot Password</h1>
    <p class="sub">Enter your account email and we’ll generate a reset link.</p>

    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
    <!-- no 'return' here → default behavior (we show a page with the link) -->

    <div class="field">
      <label for="email">Email</label>
      <input class="input" id="email" name="email" type="email" required>
    </div>

    <div class="row">
      <button class="btn" type="submit">Get reset link</button>
      <a class="link-btn" href="login.html">Back to login</a>
    </div>
  </form>
</main>
</body>
</html>
