<?php
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'user')) { header('Location: login.html'); exit; }
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: all_habits.php'); exit; }
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { die('Invalid CSRF token'); }

$userId   = (int)$_SESSION['user_id'];
$habitId  = (int)($_POST['id'] ?? 0);
$redirect = $_POST['redirect'] ?? 'all_habits.php';

// delete only if habit belongs to this user
$stmt = $mysqli->prepare("DELETE FROM habits WHERE id=? AND user_id=?");
$stmt->bind_param('ii', $habitId, $userId);
$stmt->execute();
$stmt->close();

header('Location: ' . $redirect);
exit;
