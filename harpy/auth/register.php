<?php
require_once __DIR__ . '/../models/User.php';

// Add auth.css to the header
$extra_css = '<link href="/php/harpy/css/auth.css" rel="stylesheet" />';
$GLOBALS['extra_css'] = $extra_css;

include __DIR__ . '/../includes/header.php';

$user = new User();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get role from the form
    $role = $_POST['role'] ?? 'user'; // default to 'user' if not set
    $username = trim(htmlspecialchars($_POST['username']));
    $email = trim(htmlspecialchars($_POST['email']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $password = htmlspecialchars($_POST['password']);
    $confirm_password = htmlspecialchars($_POST['confirm_password']);

    // Basic validation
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
        $response = $user->register($role, $username, $email, $phone, $password);

        if ($response['success']) {
            header("Location: login.php?success=1");
            exit;
        } else {
            $errors[] = $response['message'];
        }
    }
}
?>

<div class="auth-page">
    <main class="main-content">
        <div class="auth-container">
            <div class="auth-form">
                <h1>Create an Account</h1>

                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="success-message">
                        Registration successful! Please login with your credentials.
                    </div>
                <?php endif; ?>

                <form method="post" action="register.php">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" 
                               placeholder="Choose a username" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" 
                               placeholder="10-15 digits" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Create a password" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" 
                               name="confirm_password" placeholder="Confirm your password" required>
                    </div>

                    <!-- Added Role Selection -->
                    <div class="form-group">
                        <label for="role">Account Type</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="user" <?= (($_POST['role'] ?? '') === 'user') ? 'selected' : '' ?>>Normal User</option>
                            <option value="super_admin" <?= (($_POST['role'] ?? '') === 'super_admin') ? 'selected' : '' ?>>Super Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn">Create Account</button>

                    <div class="auth-links">
                        <p>Already have an account? <a href="login.php">Sign in</a></p>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Harpy. All rights reserved.</p>
        </div>
    </footer>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
