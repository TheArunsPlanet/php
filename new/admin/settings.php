<!-- This is admin settings page -->
<?php
include_once './includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'supperadmin') {
    header("Location: ../public/login.php");
    exit;
}
?>
<h1>Settings</h1>

<?php
include_once './includes/footer.php';
?>