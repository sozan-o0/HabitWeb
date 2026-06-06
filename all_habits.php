<?php
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'user')) { header('Location: login.html'); exit; }
require_once __DIR__ . '/config/db.php';

require_once __DIR__ . '/includes/ui.php';


$userId = (int)$_SESSION['user_id'];
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

$selectedDate = $_GET['date'] ?? null;   // YYYY-MM-DD
$monthParam   = $_GET['month'] ?? null;  // YYYY-MM
$editMode     = isset($_GET['edit']) && $_GET['edit'] === '1';
$editId       = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;

/* Resolve view */
if ($selectedDate) {
  $mode = 'date';
  $dateObj = DateTime::createFromFormat('Y-m-d', $selectedDate) ?: new DateTime();
  $monthForNav = $dateObj->format('Y-m');
  $periodTitle = $dateObj->format('F j, Y');
} else {
  $mode = 'month';
  $mObj = $monthParam ? (DateTime::createFromFormat('Y-m', $monthParam) ?: new DateTime('first day of this month'))
                      : new DateTime('first day of this month');
  $from = (clone $mObj)->modify('first day of this month')->format('Y-m-d');
  $to   = (clone $mObj)->modify('last day of this month')->format('Y-m-d');
  $monthForNav = $mObj->format('Y-m');
  $periodTitle = $mObj->format('F Y');
}

/* Sidebar avatar */
$name = $_SESSION['user_name'] ?? 'User';
$avatarPath = 'image/default_avatar.png';
if (!empty($_SESSION['user_avatar']) && is_file(__DIR__ . '/image/' . $_SESSION['user_avatar'])) {
  $avatarPath = 'image/' . $_SESSION['user_avatar'];
}
$avatarSrc = htmlspecialchars($avatarPath) . '?v=' . time();

/* Fetch habits for list */
$good = $bad = [];
if ($mode === 'date') {
  $stmt = $mysqli->prepare("SELECT id, type, title, date, created_at FROM habits WHERE user_id=? AND date=? ORDER BY id DESC");
  $stmt->bind_param('is', $userId, $selectedDate);
} else {
  $stmt = $mysqli->prepare("SELECT id, type, title, date, created_at FROM habits WHERE user_id=? AND date BETWEEN ? AND ? ORDER BY date DESC, id DESC");
  $stmt->bind_param('iss', $userId, $from, $to);
}
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
  if ($row['type']==='good') $good[] = $row; else $bad[] = $row;
}
$stmt->close();

/* Build calendar + highlight dates with data */
$calMonthObj = DateTime::createFromFormat('Y-m', $monthForNav) ?: new DateTime('first day of this month');
$mStart = (clone $calMonthObj)->modify('first day of this month')->format('Y-m-d');
$mEnd   = (clone $calMonthObj)->modify('last day of this month')->format('Y-m-d');

$datesWithData = [];
$q = $mysqli->prepare("SELECT DISTINCT date FROM habits WHERE user_id=? AND date BETWEEN ? AND ?");
$q->bind_param('iss', $userId, $mStart, $mEnd);
$q->execute();
$r = $q->get_result();
while($d = $r->fetch_assoc()){ $datesWithData[$d['date']] = true; }
$q->close();

function buildCalendar($baseYm, $selectedYmd, $withData){
  $mObj = DateTime::createFromFormat('Y-m', $baseYm) ?: new DateTime('first day of this month');
  $first = (clone $mObj)->modify('first day of this month');
  $last  = (clone $mObj)->modify('last day of this month');
  $startDow = (int)$first->format('N'); $days = (int)$last->format('j');
  $today = (new DateTime())->format('Y-m-d');

  $cells = [];
  for ($i=1; $i<$startDow; $i++) $cells[] = ['blank'=>true];
  for ($d=1; $d<=$days; $d++){
    $dObj = (clone $first)->setDate((int)$first->format('Y'), (int)$first->format('m'), $d);
    $ymd  = $dObj->format('Y-m-d');
    $cells[] = [
      'd'=>$d, 'ymd'=>$ymd,
      'today'=>$ymd===$today,
      'selected'=>$selectedYmd && $ymd===$selectedYmd,
      'has'=>isset($withData[$ymd])
    ];
  }
  return ['title'=>$mObj->format('F Y'), 'month'=>$mObj->format('Y-m'), 'cells'=>$cells];
}
$cal = buildCalendar($monthForNav, $selectedDate, $datesWithData);
$prevMonth = (DateTime::createFromFormat('Y-m', $cal['month']) ?: new DateTime())->modify('-1 month')->format('Y-m');
$nextMonth = (DateTime::createFromFormat('Y-m', $cal['month']) ?: new DateTime())->modify('+1 month')->format('Y-m');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Habits — Habit Website</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="<?= theme_body_class() ?>">


<!-- Sidebar -->
<?php render_sidebar('all', ''); ?>


<!-- Main -->
<main class="main">
  <div class="header"><h2>All Habits — <?= htmlspecialchars($periodTitle) ?></h2></div>

  <div class="page-wrap">


<!-- TOP: calendar full-width -->
<section class="top-grid">
  <div class="card-flat calendar-wrap">
    <div class="head">
      <span><?= htmlspecialchars($cal['title']) ?></span>
      <span>
        <a class="btn-white" href="all_habits.php?month=<?= htmlspecialchars($prevMonth) ?>">◀ Prev</a>
        <a class="btn-white" style="margin-left:6px" href="all_habits.php?month=<?= htmlspecialchars($nextMonth) ?>">Next ▶</a>
      </span>
    </div>
    <div class="body">
      <div class="cal-grid">
        <div class="cal-dow">Mon</div><div class="cal-dow">Tue</div><div class="cal-dow">Wed</div>
        <div class="cal-dow">Thu</div><div class="cal-dow">Fri</div><div class="cal-dow">Sat</div><div class="cal-dow">Sun</div>
        <?php foreach($cal['cells'] as $c): ?>
          <?php if (!empty($c['blank'])): ?>
            <div></div>
          <?php else:
            $cls = 'cal-cell';
            if (!empty($c['selected'])) $cls .= ' selected';
            if (!empty($c['has']))      $cls .= ' has';
          ?>
            <div class="<?= $cls ?>">
              <a href="all_habits.php?date=<?= htmlspecialchars($c['ymd']) ?>">
                <?php if (!empty($c['today'])): ?>
                  <span class="cal-today"><?= (int)$c['d'] ?></span>
                <?php else: ?>
                  <?= (int)$c['d'] ?>
                <?php endif; ?>
              </a>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>


    <!-- LISTS -->
    <section class="lists-grid">
      <!-- Good -->
      <div class="card-flat">
        <div class="head">
          <span>Good Habits <span class="badge good"><?= count($good) ?></span></span>
          <span>&nbsp;</span>
        </div>
        <div class="body">
          <?php if (empty($good)): ?>
            <div class="empty">No good habits <?= $mode==='date'?'on this date.':'in this month.' ?></div>
          <?php else: foreach($good as $g): ?>
            <div class="list-item">
              <div><?= htmlspecialchars($g['title']) ?></div>
              <div class="meta"><?= htmlspecialchars($g['date']) ?> • <?= htmlspecialchars($g['created_at']) ?></div>

              <?php if ($editMode && $editId === (int)$g['id']): ?>
                <form class="inline-edit" method="post" action="./edit_habit.php">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                  <input type="hidden" name="redirect" value="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1">
                  <input class="input" name="title" value="<?= htmlspecialchars($g['title']) ?>" required>
                  <button class="btn-white" type="submit">Save</button>
                  <a class="btn-white muted" href="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1">Cancel</a>
                </form>
              <?php elseif ($editMode): ?>
                <div class="inline-edit">
                  <a class="btn-white" href="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1&edit_id=<?= (int)$g['id'] ?>">Edit</a>
                  <form method="post" action="./delete_habit.php">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                    <input type="hidden" name="redirect" value="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1">
                    <button class="btn-white danger" type="submit">Delete</button>
                  </form>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>

      <!-- Bad -->
      <div class="card-flat">
        <div class="head">
          <span>Bad Habits <span class="badge bad"><?= count($bad) ?></span></span>
          <span>&nbsp;</span>
        </div>
        <div class="body">
          <?php if (empty($bad)): ?>
            <div class="empty">No bad habits <?= $mode==='date'?'on this date.':'in this month.' ?></div>
          <?php else: foreach($bad as $b): ?>
            <div class="list-item">
              <div><?= htmlspecialchars($b['title']) ?></div>
              <div class="meta"><?= htmlspecialchars($b['date']) ?> • <?= htmlspecialchars($b['created_at']) ?></div>

              <?php if ($editMode && $editId === (int)$b['id']): ?>
                <form class="inline-edit" method="post" action="./edit_habit.php">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                  <input type="hidden" name="redirect" value="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1">
                  <input class="input" name="title" value="<?= htmlspecialchars($b['title']) ?>" required>
                  <button class="btn-white" type="submit">Save</button>
                  <a class="btn-white muted" href="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1">Cancel</a>
                </form>
              <?php elseif ($editMode): ?>
                <div class="inline-edit">
                  <a class="btn-white" href="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1&edit_id=<?= (int)$b['id'] ?>">Edit</a>
                  <form method="post" action="./delete_habit.php">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                    <input type="hidden" name="redirect" value="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1">
                    <button class="btn-white danger" type="submit">Delete</button>
                  </form>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </section>

    <!-- bottom-left action -->
    <div class="actions-footer">
      <?php if ($editMode): ?>
        <a class="btn-white" href="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>">Done</a>
      <?php else: ?>
        <a class="btn-white" href="all_habits.php?<?= $mode==='date'?'date='.htmlspecialchars($selectedDate):'month='.htmlspecialchars($monthForNav) ?>&edit=1">Edit</a>
      <?php endif; ?>
    </div>

  </div>
</main>

</body>
</html>
