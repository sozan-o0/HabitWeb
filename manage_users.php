<?php
// manage_users.php — Admin: full user management (actions)
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'admin')) {
  header('Location: login.html'); exit;
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/ui.php';

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

$q = "SELECT id, name, email, user_type, status, created_at,
             IFNULL(DATE_FORMAT(last_login_at, '%Y-%m-%d %H:%i'), '—') AS last_login_at,
             IFNULL(last_login_ip, '—') AS last_login_ip
      FROM users
      ORDER BY id DESC";
$result = $mysqli->query($q);
$users  = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Users — Habit Website</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <style>
    .table-wrap{overflow:auto;background:#fff;border:1px solid #e8eef0;border-radius:14px}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{padding:10px 12px;border-bottom:1px solid #eef2f6;text-align:left}
    .pill{padding:2px 8px;border-radius:999px;font-size:.8rem;border:1px solid #ddd}
    .pill.active{background:#e9fff4;color:#116a3a;border-color:#bfead7}
    .pill.blocked{background:#ffeaea;color:#8b1a1a;border-color:#ffb3b3}
    .actions form{display:inline}
  </style>
</head>
<body class="<?= theme_body_class() ?>">

<?php render_sidebar('users'); ?>

<main class="main">
  <div class="header">
    <h2>Manage Users</h2>
    <a class="btn" href="admin_dashboard.php">Back to Overview</a>
  </div>

  <?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="notice success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
    <?php unset($_SESSION['flash_success']); ?>
  <?php endif; ?>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="notice error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
    <?php unset($_SESSION['flash_error']); ?>
  <?php endif; ?>

  <section class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th>
          <th>Joined</th><th>Last Login</th><th>Last IP</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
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
            <td><?= htmlspecialchars($u['last_login_at']) ?></td>
            <td><?= htmlspecialchars($u['last_login_ip']) ?></td>
            <td class="actions">
              <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                <?php if ($u['status'] === 'active'): ?>
                  <form method="post" action="admin_user_action.php">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                    <input type="hidden" name="action" value="block">
                    <button class="btn" type="submit">Block</button>
                  </form>
                <?php else: ?>
                  <form method="post" action="admin_user_action.php">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                    <input type="hidden" name="action" value="unblock">
                    <button class="btn" type="submit">Unblock</button>
                  </form>
                <?php endif; ?>

                <?php if ($u['user_type'] !== 'admin'): ?>
                  <form method="post" action="admin_user_action.php" onsubmit="return confirm('Delete this user permanently?');">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                    <input type="hidden" name="action" value="delete">
                    <button class="btn" type="submit">Delete</button>
                  </form>
                <?php endif; ?>
              <?php else: ?>
                <span style="opacity:.7">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
          <tr><td colspan="9">No users.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
</main>

<script>setTimeout(()=>{document.querySelectorAll('.notice').forEach(n=>n.remove())},4000);</script>
</body>
</html>
