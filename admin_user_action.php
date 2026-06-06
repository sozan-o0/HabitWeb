<?php
// admin_user_action.php — Admin actions for users
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'admin')) {
  header('Location: login.html'); exit;
}
require_once __DIR__ . '/config/db.php';

function back($msg = null, $ok = false){
  if ($msg) $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $msg;
  header('Location: admin_dashboard.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') back();
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) back('Session expired. Please try again.');

$action = $_POST['action'] ?? '';
$uid    = (int)($_POST['user_id'] ?? 0);
if ($uid <= 0) back('Invalid user.');

if ($uid === (int)$_SESSION['user_id'] && $action !== 'unblock') {
  back('You cannot perform this action on your own account.');
}

// load target
$stmt = $mysqli->prepare("SELECT id, user_type, email FROM users WHERE id=? LIMIT 1");
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result();
$u = $res->fetch_assoc();
$stmt->close();
if (!$u) back('User not found.');

switch ($action) {
  case 'block':
    $q = $mysqli->prepare("UPDATE users SET status='blocked' WHERE id=? LIMIT 1");
    $q->bind_param('i', $uid); $q->execute(); $q->close();
    back('User blocked.', true);

  case 'unblock':
    $q = $mysqli->prepare("UPDATE users SET status='active' WHERE id=? LIMIT 1");
    $q->bind_param('i', $uid); $q->execute(); $q->close();
    back('User unblocked.', true);

  case 'delete':
    if ($u['user_type'] === 'admin') back('Cannot delete an admin.');
    // related cleanup
    $d1 = $mysqli->prepare("DELETE FROM habits WHERE user_id=?");
    $d1->bind_param('i', $uid); $d1->execute(); $d1->close();
    if (!empty($u['email'])) {
      $d2 = $mysqli->prepare("DELETE FROM password_resets WHERE email=?");
      $d2->bind_param('s', $u['email']); $d2->execute(); $d2->close();
    }
    $d3 = $mysqli->prepare("DELETE FROM users WHERE id=? LIMIT 1");
    $d3->bind_param('i', $uid); $d3->execute(); $d3->close();
    back('User deleted.', true);

  default:
    back('Unknown action.');
}
