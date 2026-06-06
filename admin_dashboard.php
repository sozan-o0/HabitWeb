<?php
// admin_dashboard.php — Admin OVERVIEW (read-only summary)
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'admin')) {
  header('Location: login.html'); exit;
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/ui.php';

// KPIs
$total = $active = $blocked = $admins = 0;

if ($res = $mysqli->query("SELECT COUNT(*) AS c FROM users")) {
  $row = $res->fetch_assoc(); $total = (int)$row['c']; $res->free();
}
if ($res = $mysqli->query("SELECT COUNT(*) AS c FROM users WHERE status='active'")) {
  $row = $res->fetch_assoc(); $active = (int)$row['c']; $res->free();
}
if ($res = $mysqli->query("SELECT COUNT(*) AS c FROM users WHERE status='blocked'")) {
  $row = $res->fetch_assoc(); $blocked = (int)$row['c']; $res->free();
}
if ($res = $mysqli->query("SELECT COUNT(*) AS c FROM users WHERE user_type='admin'")) {
  $row = $res->fetch_assoc(); $admins = (int)$row['c']; $res->free();
}

// Recent signups (last 10)
$q = "SELECT id, name, email, user_type, status, created_at
      FROM users
      ORDER BY id DESC
      LIMIT 10";
$result = $mysqli->query($q);
$recent = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Overview — Habit Website</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <style>
    .kpis{display:grid;gap:12px;grid-template-columns:repeat(4,minmax(150px,1fr));margin-bottom:16px}
    .kpi{background:#fff;border:1px solid #e8eef0;border-radius:14px;padding:14px}
    .kpi .lbl{color:#6b6f76;font-size:.9rem}
    .kpi .val{font-size:1.6rem;font-weight:800;color:#4b1463}
    .card{background:#fff;border:1px solid #e8eef0;border-radius:14px;overflow:hidden}
    .card .pad{padding:16px}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{padding:10px 12px;border-bottom:1px solid #eef2f6;text-align:left}
    .pill{padding:2px 8px;border-radius:999px;font-size:.8rem;border:1px solid #ddd}
    .pill.active{background:#e9fff4;color:#116a3a;border-color:#bfead7}
    .pill.blocked{background:#ffeaea;color:#8b1a1a;border-color:#ffb3b3}
  </style>
</head>
<body class="<?= theme_body_class() ?>">

<?php render_sidebar('overview'); ?>

<main class="main">
  <div class="header">
    <h2>Admin Overview</h2>

  </div>

  <section class="kpis">
    <div class="kpi"><div class="lbl">Total Users</div><div class="val"><?= $total ?></div></div>
    <div class="kpi"><div class="lbl">Active</div><div class="val"><?= $active ?></div></div>
    <div class="kpi"><div class="lbl">Blocked</div><div class="val"><?= $blocked ?></div></div>
    <div class="kpi"><div class="lbl">Admins</div><div class="val"><?= $admins ?></div></div>
  </section>

  <section class="card">
    <div class="pad">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <h3 style="margin:0;color:#4b1463">Recent Sign-ups</h3>
        <a class="btn" href="manage_users.php">Manage Users</a>
      </div>
      <div style="overflow:auto;">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $u): ?>
              <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['user_type']) ?></td>
                <td>
                  <?php if ($u['status'] === 'active'): ?>
                    <span class="pill active">active</span>
                  <?php else: ?>
                    <span class="pill blocked">blocked</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($u['created_at'] ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($recent)): ?>
              <tr><td colspan="6">No users yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>
</body>
</html>
