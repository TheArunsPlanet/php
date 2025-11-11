<?php
require_once __DIR__ . '/../../models/User.php';

$user = new User();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = 'user';
    $username = trim(htmlspecialchars($_POST['username']));
    $email = trim(htmlspecialchars($_POST['email']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $password = htmlspecialchars($_POST['password']);
    $confirm_password = htmlspecialchars($_POST['confirm_password']);

    // ✅ Basic validation
    if (empty($username) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        $errors[] = "Phone number must contain only digits (10–15).";
    }

    if (empty($errors)) {
        // ✅ Call register() which already handles PDO errors internally
        $response = $user->register($role, $username, $email, $phone, $password);

        if ($response['success']) {
            // Redirect on success
            header("Location: ../auth/login.php?success=1");
            exit;
        } else {
            // Push user-friendly message from User::register()
            $errors[] = $response['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        form { max-width: 400px; margin: auto; }
        ul { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Register</h1>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="register.php" method="post">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required><br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required><br><br>

        <input type="submit" value="Register">
    </form>

    <p><a href="../auth/login.php">Already have an account? Login</a></p>
</body>
</html>
