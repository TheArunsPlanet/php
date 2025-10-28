<?php
    include_once './includes/header.php';
    // Removed session_start() - it's already called in header.php

    // Check if user is logged in
    if (!(
        (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) ||
        (isset($_SESSION['role']) && $_SESSION['role'] === 'supperadmin')
    )) {
        header("Location: ../public/login.php");
        exit;
    }

    // Get username from session
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_SESSION['supperadmin_name']) ? $_SESSION['supperadmin_name'] : 'Admin');
?>

    <div class="welcome-header">
        <h1 class="welcome-message">Welcome back, <span class="username"><?php echo htmlspecialchars($username); ?></span>!</h1>
        <p>You are now logged in to the admin dashboard.</p>
    </div>

    <div class="dashboard-content">
        <div class="dashboard-card">
            <h3>Dashboard Overview</h3>
            <p>Manage your admin panel settings and view system statistics.</p>
            <a href="#" class="btn">View Dashboard</a>
        </div>

        <div class="dashboard-card">
            <h3>User Management</h3>
            <p>Manage user accounts, permissions, and access controls.</p>
            <a href="users.php" class="btn">Manage Users</a>
        </div>

        <div class="dashboard-card">
            <h3>System Settings</h3>
            <p>Configure system settings, preferences, and integrations.</p>
            <a href="settings.php" class="btn">View Settings</a>
        </div>

        <div class="dashboard-card">
            <h3>Contacts View</h3>
            <p>View detailed analytics, generate reports, and track performance.</p>
            <a href="contactsview.php" class="btn">View Contacts</a>
        </div>

        <div class="dashboard-card">
            <h3>System Health</h3>
            <p>Monitor system performance, uptime, and health metrics.</p>
            <a href="#" class="btn">Check Status</a>
        </div>

        <div class="dashboard-card">
            <h3>Quick Actions</h3>
            <p>Access frequently used tools and perform common tasks.</p>
            <a href="#" class="btn">Quick Tools</a>
        </div>
    </div>
<?php
    include_once './includes/footer.php';
?>