<?php
    include 'includes/header.php';
    include_once __DIR__ . '/classes/settings.php';
    
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'supperadmin') {
        header("Location: ../public/login.php");
        exit;
    }

    $title = "";
    $logo = "";
    $description = "";
    $message = "";
    $message_type = "";

    // Load current values on GET so the form shows what's stored
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $current = Settings::getHeader();
        if ($current) {
            $title = $current['title'] ?? '';
            $logo = $current['logo'] ?? '';
            $description = $current['description'] ?? '';
        }
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = htmlspecialchars(trim($_POST['title']));
        $logo = htmlspecialchars(trim($_POST['logo']));
        $description = htmlspecialchars(trim($_POST['description']));
    }

    if ($title && $description) {
        $result = Settings::updateHeader($title, $logo, $description);
        if ($result['ok'] && $result['affected'] > 0) {
            $message = "Header updated successfully.";
            $message_type = "success";
        } else if ($result['ok'] && $result['affected'] === 0) {
            $message = "No rows were updated. Ensure header_settings has a record with id = 1.";
            $message_type = "warning";
        } else {
            $message = "Update failed: " . $result['message'];
            $message_type = "error";
        }
    }
?>
    <link rel="stylesheet" href="./assets/css/styles.css">

    <div class="admin-container">
        <div class="card">
            <h1 class="page-title">Header Settings</h1>

            <?php if (!empty($message)): ?>
                <div class="notice <?php echo $message_type; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form class="form" action="" method="post">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input class="input" type="text" name="title" id="title" value="<?php echo $title; ?>" placeholder="Enter site title">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <input class="input" type="text" name="description" id="description" value="<?php echo $description; ?>" placeholder="Enter site description">
                </div>
                <div class="form-group">
                    <label for="logo">Logo</label>
                    <input class="input" type="text" name="logo" id="logo" value="<?php echo $logo; ?>" placeholder="Enter site logo">
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>

<?php
include 'includes/footer.php';
?>
