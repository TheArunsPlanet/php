<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Harpy</title>
    <link rel="stylesheet" href="/php/harpy/admin/css/admin-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/php/harpy/admin/access/style.css">
    <?php
    // Include any custom CSS files
    if (isset($GLOBALS['custom_css']) && is_array($GLOBALS['custom_css'])) {
        foreach ($GLOBALS['custom_css'] as $cssFile) {
            echo "<link rel=\"stylesheet\" href=\"/php/harpy/$cssFile\">\n";
        }
    }
    ?>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Harpy Admin</h2>
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="/php/harpy/admin/allposts.php" class="<?php echo $current_page == 'allposts.php' ? 'active' : ''; ?>">
                        <i class="fas fa-newspaper"></i> All Posts
                    </a>
                </li>
                <li>
                    <a href="/php/harpy/admin/index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="/php/harpy/admin/create.php" class="<?php echo $current_page == 'create.php' ? 'active' : ''; ?>">
                        <i class="fas fa-plus-circle"></i> Create
                    </a>
                </li>
                <li>
                    <a href="/php/harpy/admin/myposts.php" class="<?php echo $current_page == 'myposts.php' ? 'active' : ''; ?>">
                        <i class="fas fa-newspaper"></i> My Posts
                    </a>
                </li>
                <li>
                    <a href="/php/harpy/admin/monetization.php" class="<?php echo $current_page == 'monetization.php' ? 'active' : ''; ?>">
                        <i class="fas fa-dollar-sign"></i> Monetization
                    </a>
                </li>
                <?php if ($_SESSION['role'] === 'super_admin'): ?>
                    <li>
                        <a href="/php/harpy/admin/access/index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i> JWT
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="/php/harpy/auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <header class="header">
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="header-actions">
                    <span class="welcome-msg">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                </div>
            </header>
            <main class="content">