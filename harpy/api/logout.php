<!-- Logout -->
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    unset($_SESSION['user_id']);
    unset($_SESSION['username']);
    unset($_SESSION['role']);
}
header("Location: /php/harpy/api/login.php");
exit;