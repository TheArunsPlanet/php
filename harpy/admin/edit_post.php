<?php
include 'includes/header.php';
include 'models/posts.php';

$posts = new Posts();

// Get post ID from URL
if (!isset($_GET['id'])) {
    echo "No post ID provided.";
    exit;
}

$id = $_GET['id'];


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $update = $posts->updatePost($id, $title, $content);
    if ($update['success']) {
        echo "Post updated successfully.";
        header("Location: myposts.php");
        exit;
        // $response = $posts->getPostById($id);
    } else {
        echo "Failed to update post.";
    }
} else {
    $response = $posts->getPostById($id);
}

$post = $response['post'];
?>

<h1>Edit Post</h1>

<form method="POST">
    <label>Title:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']); ?>" required><br><br>

    <label>Content:</label><br>
    <textarea name="content" rows="5" required><?= htmlspecialchars($post['content']); ?></textarea><br><br>

    <button type="submit">Update Post</button>
</form>

<?php include 'includes/footer.php'; ?>
