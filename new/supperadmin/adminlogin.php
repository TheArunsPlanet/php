<?php
require_once '../auth/auth.php';
include_once '../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = htmlspecialchars(trim($_POST['phone']));
    $password = $_POST['password'];

    $supperadmin = new Supperadmin(null, $phone, null, $password);

    if ($supperadmin->login()) {
        header("Location: " . BASE_URL . "admin/index.php");
        exit;
    } else {
        $error = "Invalid phone number or password.";
    }
}
?>
<main>
    <div class="container">
        <div class="form-container login-form fade-in">
            <form action="adminlogin.php" method="post" novalidate>
                <h2>Supper Admin Login</h2>

                <?php if ($error): ?>
                    <div class="error-message" style="color:red; margin-bottom: 10px;">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        placeholder="Enter your phone number" 
                        required 
                        maxlength="15" 
                        pattern="[0-9]{10,15}" 
                        autocomplete="tel">
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your password" 
                        required 
                        autocomplete="current-password">
                </div>

                <button type="submit" class="btn">Login</button>
            </form>

            <div class="form-links" style="margin-top: 10px;">
                <a href="adminregister.php">Don't have an account? Register here</a>
            </div>
        </div>
    </div>
</main>

<?php
    include_once '../includes/footer.php';
?>
