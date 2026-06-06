<?php
// update_profile.php
session_start();
if (empty($_SESSION['user_id']) || (($_SESSION['user_type'] ?? '') !== 'user')) {
  header('Location: login.html'); exit;
}
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: profile.php'); exit; }
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
  $_SESSION['flash_error'] = "Session expired. Please try again.";
  header('Location: profile.php'); exit;
}

$user_id = (int)$_SESSION['user_id'];
$name    = trim($_POST['name'] ?? '');
if ($name === '') {
  $_SESSION['flash_error'] = "Name cannot be empty.";
  header('Location: profile.php'); exit;
}

// Destination folder
$uploadDirFs = __DIR__ . '/image/';
if (!is_dir($uploadDirFs)) { @mkdir($uploadDirFs, 0777, true); }

$avatarFileName = null;

// Only run upload logic if a file was actually selected
if (!empty($_FILES['avatar']['name']) && is_uploaded_file($_FILES['avatar']['tmp_name'])) {
  $file = $_FILES['avatar'];
  $tmp  = $file['tmp_name'];
  $size = (int)$file['size'];
  $err  = (int)$file['error'];

  if ($err !== UPLOAD_ERR_OK) {
    $_SESSION['flash_error'] = "Upload failed (code $err). Please try again.";
    header('Location: profile.php'); exit;
  }

  // Detect MIME
  $mime = '';
  if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo) { $mime = finfo_file($finfo, $tmp); finfo_close($finfo); }
  }
  if ($mime === '' || $mime === false) {
    $info = @getimagesize($tmp);
    if ($info && isset($info['mime'])) $mime = $info['mime'];
  }

  // Allowed types
  $allowed = [
    'image/jpeg' => 'jpg',
    'image/pjpeg' => 'jpg',
    'image/png'  => 'png',
    'image/x-png'=> 'png',
    'image/webp' => 'webp',
    'image/avif' => 'avif',
  ];
  if (!isset($allowed[$mime])) {
    $_SESSION['flash_error'] = "Only JPG, PNG, WEBP, or AVIF images are allowed. (Detected: $mime)";
    header('Location: profile.php'); exit;
  }
  if ($size > 2 * 1024 * 1024) {
    $_SESSION['flash_error'] = "Image too large. Max 2 MB.";
    header('Location: profile.php'); exit;
  }

  // Generate filename and move
  $ext  = $allowed[$mime];
  $avatarFileName = 'user_' . $user_id . '_' . time() . '.' . $ext;
  $dest = $uploadDirFs . $avatarFileName;

  if (!@move_uploaded_file($tmp, $dest)) {
    $_SESSION['flash_error'] = "Upload failed. Please try again.";
    header('Location: profile.php'); exit;
  }

  // ✅ IMPORTANT: Update session so sidebar sees the new avatar immediately
$_SESSION['user_avatar'] = $avatarFileName;
$_SESSION['avatar_ver']  = time();

}

// Update DB (with or without avatar)
if ($avatarFileName) {
  $stmt = $mysqli->prepare("UPDATE users SET name=?, avatar=? WHERE id=?");
  $stmt->bind_param('ssi', $name, $avatarFileName, $user_id);
} else {
  $stmt = $mysqli->prepare("UPDATE users SET name=? WHERE id=?");
  $stmt->bind_param('si', $name, $user_id);
}
$stmt->execute();
$stmt->close();

// Keep session display name fresh
$_SESSION['user_name'] = $name;

// Flash message + PRG redirect so the sidebar re-renders with the new session
$_SESSION['flash_success'] = $avatarFileName ? "Profile & avatar updated successfully!" : "Profile updated successfully!";
header('Location: profile.php?updated=1');
exit;
