<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /php/harpy/api/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Supper Admin</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="getkey.php">Get Key</a></li>
            <li><a href="endpoints.php">Endpoints</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <h1>Welcome Supper Admin</h1>
    <p>Please get your key get posts access</p>
</body>
</html>