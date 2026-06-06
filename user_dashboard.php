<?php
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'user')) {
  header('Location: login.html'); exit;
}
require_once __DIR__ . '/config/db.php';

require_once __DIR__ . '/includes/ui.php';


// selected date
$selectedDate = $_GET['date'] ?? date('Y-m-d');

// CSRF
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

// fetch list for this date
$good = $bad = [];
$stmt = $mysqli->prepare("SELECT type, title FROM habits WHERE user_id=? AND date=? ORDER BY id DESC");
$stmt->bind_param('is', $_SESSION['user_id'], $selectedDate);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
  if ($row['type']==='good') $good[] = $row['title'];
  else $bad[] = $row['title'];
}
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Dashboard — Habit Website</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="<?= theme_body_class() ?>">


<!-- Sidebar -->
<?php render_sidebar('add', ''); ?>


<!-- Main -->
<main class="main">
  <div class="header">
    <h2>Add your habits</h2>
  </div>

  <!-- Calendar bar -->
  <section class="card">
    <div class="pad calbar">
      <form method="get" class="form-row">
        <label for="d" style="font-weight:600;color:#4b1463">Select date</label>
        <input id="d" class="input" type="date" name="date" value="<?= htmlspecialchars($selectedDate) ?>">
        <button class="btn" type="submit">Go</button>
      </form>
    </div>
  </section>

  <!-- Two cards: Good / Bad -->
  <section class="grid grid-2" style="margin-top:16px">
    <!-- Good -->
    <div class="card">
      <div class="hero good">Good Habit</div>
      <div class="pad">
        <form class="form-row" action="add_habits.php" method="post">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <input type="hidden" name="date" value="<?= htmlspecialchars($selectedDate) ?>">
          <input class="input" name="good_habit" placeholder="e.g., Drink water">
          <button class="btn" type="submit">Add</button>
        </form>

        <h4 class="section-title">Today’s Good <span class="badge good"><?= count($good) ?></span></h4>
        <?php if (empty($good)): ?>
          <div class="empty">No good habits saved.</div>
        <?php else: ?>
          <ul class="nice">
            <?php foreach($good as $g): ?><li><?= htmlspecialchars($g) ?></li><?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>

    <!-- Bad -->
    <div class="card">
      <div class="hero bad">Bad Habit</div>
      <div class="pad">
        <form class="form-row" action="add_habits.php" method="post">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <input type="hidden" name="date" value="<?= htmlspecialchars($selectedDate) ?>">
          <input class="input" name="bad_habit" placeholder="e.g., Skip breakfast">
          <button class="btn" type="submit">Add</button>
        </form>

        <h4 class="section-title">Today’s Bad <span class="badge bad"><?= count($bad) ?></span></h4>
        <?php if (empty($bad)): ?>
          <div class="empty">No bad habits saved.</div>
        <?php else: ?>
          <ul class="nice">
            <?php foreach($bad as $b): ?><li><?= htmlspecialchars($b) ?></li><?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

</body>
</html>
