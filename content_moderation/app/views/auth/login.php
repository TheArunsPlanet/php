<?php
session_start(); // ✅ Start session to store login info
require_once __DIR__ . '/../../models/User.php';

$user = new User();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim(htmlspecialchars($_POST['phone']));
    $password = htmlspecialchars($_POST['password']);

    if (empty($phone) || empty($password)) {
        $errors[] = "Phone and password are required.";
    } else {
        $response = $user->login($phone, $password);

        if ($response['success']) {
            // ✅ Store session info (you can store only minimal data)
            $_SESSION['user_id'] = $response['user']['id'];
            $_SESSION['username'] = $response['user']['username'];
            $_SESSION['role'] = $response['user']['role'];

            // Redirect to dashboard based on role
            if ($response['user']['role'] === 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../user/index.php");
            }
            exit;
        } else {
            $errors[] = $response['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        form { max-width: 400px; margin: auto; }
        ul { color: red; }
    </style>
</head>
<body>
    <h1>Login</h1>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label>Phone:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>

    <p><a href="../auth/register.php">Don’t have an account? Register</a></p>
</body>
</html>
