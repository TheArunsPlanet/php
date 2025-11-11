<?php
include 'includes/header.php';
include 'models/posts.php';

if (!isset($_GET['id'])) {
    echo "No post ID provided.";
    exit;
}

$id = $_GET['id'];

$posts = new Posts();
$delete = $posts->deletePost($id); // Make sure you have this function

if ($delete['success']) {
    echo "Post deleted successfully.";
    echo "<a href='my_posts.php'>Go back to posts</a>";
} else {
    echo "Failed to delete post.";
}
?>
