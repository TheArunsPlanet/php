<?php 
include 'includes/header.php';
include 'models/posts.php';

$posts = new Posts();
$allPosts = $posts->getPosts(); // ✅ fixed method name
?>

<h1>All Posts</h1>

<?php if ($allPosts['success']): ?>
    <?php foreach ($allPosts['posts'] as $post): ?>
        <h2><?= htmlspecialchars($post['title']); ?></h2>
        <p><?= htmlspecialchars($post['content']); ?></p>
        <hr>
    <?php endforeach; ?>
<?php else: ?>
    <p><?= htmlspecialchars($allPosts['message']); ?></p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
