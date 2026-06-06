<?php
/**
 * includes/ui.php
 * Shared helpers + sidebar renderer for USER and ADMIN
 * Safe to include multiple times (guards with function_exists).
 */

if (!function_exists('theme_body_class')) {
  function theme_body_class(): string {
    $t = $_SESSION['user_theme'] ?? 'light';
    return $t === 'dark' ? 'theme-dark' : 'theme-light';
  }
}

function resolve_avatar_src(): string {
  // Always read avatar filename from session
  $file = $_SESSION['user_avatar'] ?? '';

  // If user has uploaded avatar
  if ($file !== '') {
    $path = "image/" . basename($file);
    if (is_file(__DIR__ . "/../$path")) {
      return $path . '?v=' . ($_SESSION['avatar_ver'] ?? time());
    }
  }

  // Fallback default avatar
  $default = "image/default_avatar.png";
  if (is_file(__DIR__ . "/../$default")) {
    return $default . '?v=' . time();
  }

  // Final fallback (should never be needed)
  return 'https://via.placeholder.com/44x44.png?text=U';
}


if (!function_exists('render_sidebar')) {
  /**
   * Render the left sidebar.
   * $active: one of 'add','all','profile','settings','overview','users','admin_settings','home'
   */
  function render_sidebar(string $active = ''): void {
    $isAdmin = (($_SESSION['user_type'] ?? '') === 'admin');
    $name    = $_SESSION['user_name'] ?? 'User';
    $avatar  = resolve_avatar_src();

    // helper to mark active
    $is = function(string $key) use ($active): string {
      return $active === $key ? ' style="background:rgba(255,255,255,.16)"' : '';
    };

    echo '<aside class="sidebar">';
    echo '  <div class="brand">'.($isAdmin ? 'Habit Tracker • Admin' : 'Habit Tracker').'</div>';

    // profile chip
    echo '  <div class="profile">';
    echo '    <div class="avatar" style="background:#fff url(\''.htmlspecialchars($avatar).'\') center/cover no-repeat;"></div>';
    echo '    <div>';
    echo '      <div style="font-weight:700;line-height:1">'.htmlspecialchars($name).'</div>';
    echo '      <div style="opacity:.8;font-size:.85rem">'.($isAdmin ? 'Administrator' : 'Welcome ✨').'</div>';
    echo '    </div>';
    echo '  </div>';

    echo '  <nav class="menu" style="display:grid;gap:8px">';
    if ($isAdmin) {
      // ADMIN MENU
// inside render_sidebar(), admin block
echo '    <a href="admin_dashboard.php"'.$is('overview').'>🏠 Overview</a>';
echo '    <a href="manage_users.php"'.$is('users').'>👥 Manage Users</a>';  // <— THIS LINE
echo '    <a href="settings.php"'.$is('settings').'>⚙️ Settings</a>';

    } else {
      // USER MENU
      echo '    <a href="user_dashboard.php"'.$is('add').'>➕ Add Habit</a>';
      echo '    <a href="all_habits.php"'.$is('all').'>📋 All Habits</a>';
      echo '    <a href="profile.php"'.$is('profile').'>👤 Profile</a>';
      echo '    <a href="settings.php"'.$is('settings').'>⚙️ Settings</a>';
    }
  
    echo '    <a href="logout.php">🚪 Logout</a>';
    echo '  </nav>';

    echo '</aside>';
  }
}
