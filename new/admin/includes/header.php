<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Prevent cached back access after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="/php/new/admin/assets/css/styles.css">
    <script>
      // If page is restored from the browser back/forward cache, force reload
      window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
          window.location.reload();
        }
      });
    </script>
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="top-nav">
        <div class="nav-left">
            <button class="mobile-menu-toggle" id="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="nav-brand">
                <span class="brand-text">Something</span>
            </div>
        </div>
        <div class="nav-right">
            <div class="user-info">
                <span class="user-name">
                    Welcome, 
                    <?php 
                    echo isset($_SESSION['username']) 
                        ? htmlspecialchars($_SESSION['username']) 
                        : 'Admin'; 
                    ?>
                </span>
                <a href="../auth/logout.php" class="nav-logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav">
        <ul class="sidebar-menu">
            <li class="sidebar-item active">
                <a href="index.php" class="sidebar-link">
                    <span class="sidebar-icon">🏠</span>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'supperadmin'): ?>
            <li class="sidebar-item">
                <a href="users.php" class="sidebar-link">
                    <span class="sidebar-icon">👥</span>
                    <span class="sidebar-text">Users</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="contactsview.php" class="sidebar-link">
                    <span class="sidebar-icon">💬</span>
                    <span class="sidebar-text">Contacts</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="headersettings.php" class="sidebar-link">
                    <!-- I need header icon -->
                    <span class="sidebar-icon">🏠</span>
                    <span class="sidebar-text">Headers settings</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="homesettings.php" class="sidebar-link">
                    <span class="sidebar-icon">🏠</span>
                    <span class="sidebar-text">Homepage Settings</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="settings.php" class="sidebar-link">
                    <span class="sidebar-icon">⚙️</span>
                    <span class="sidebar-text">Settings</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Main Content Area -->
    <main class="main-content">