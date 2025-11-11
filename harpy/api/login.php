<?php
session_start(); // ✅ Start session to store login info
require_once __DIR__ . '/models/apiclients.php';

// Add auth.css to the header
$extra_css = '<link href="/php/harpy/css/auth.css" rel="stylesheet" />';
$GLOBALS['extra_css'] = $extra_css;

include __DIR__ . '/../includes/header.php';

$user = new apiclients();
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
            $_SESSION['user_id'] = $response['api_client']['id'];
            $_SESSION['username'] = $response['api_client']['username'];
            $_SESSION['role'] = $response['super_admin']; 
            // Redirect to home page after successful login
            if ($response['super_admin']) {
                header("Location: /php/harpy/api/index.php");
                exit;
            }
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
                <h1>Hello Super Admin Welcome Back</h1>
                
                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="post">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control" 
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" 
                               placeholder="Enter your phone number" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" 
                               class="form-control" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" class="btn">Sign In</button>

                    <div class="auth-links">
                        <p>Don't have an account? <a href="register.php">Create one</a></p>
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
