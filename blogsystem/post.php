<?php
require_once 'config/config.php';

$conn = (new Config())->connect();

// Get post with author name
$stmt = $conn->prepare("
    SELECT posts.*, authors.name AS author_name
    FROM posts
    JOIN authors ON posts.author_id = authors.id
    WHERE posts.id = :id
");
$stmt->execute([':id' => $_GET['id']]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

// Get comments with author names
$stmt = $conn->prepare("
    SELECT *
    FROM comments
    WHERE post_id = :id
    ORDER BY id ASC
");
$stmt->execute([':id' => $_GET['id']]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Handle new comment submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $commenter_name = htmlspecialchars($_POST['commenter_name']);
    $content = htmlspecialchars($_POST['content']);
    $post_id = $_GET['id'];

    $stmt = $conn->prepare("INSERT INTO comments (content, commenter_name, post_id, created_at) VALUES (:content, :commenter_name, :post_id, NOW())");
    $stmt->execute([
        ':content' => $content,
        ':commenter_name' => $commenter_name,
        ':post_id' => $post_id
    ]);

    header("Location: post.php?id=" . $post_id);
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> - My Blog</title>
    <link rel="stylesheet" href="/php/blogsystem/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php" class="logo">My Blog</a></h1>
            <p class="tagline">Sharing thoughts and ideas</p>
        </div>
    </header>
    
    <nav>
        <div class="container">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="new_post.php">New Post</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <article class="single-post">
            <div class="post-header">
                <h1 class="post-title"><?= htmlspecialchars($post['title']) ?></h1>
                <div class="post-meta">
                    <span class="post-author">By <?= htmlspecialchars($post['author_name']) ?></span>
                    <span class="post-date"><?= date('F j, Y', strtotime($post['created_at'])) ?></span>
                </div>
            </div>
            
            <div class="post-content">
                <?= nl2br(htmlspecialchars($post['content'])) ?>
            </div>
            
            <div class="post-actions">
                <a href="index.php" class="btn btn-secondary">← Back to Posts</a>
            </div>
        </article>

        <section class="comments-section">
            <div class="section-header">
                <h2>Comments</h2>
                <span class="comment-count"><?= count($comments) ?> <?= count($comments) === 1 ? 'Comment' : 'Comments' ?></span>
            </div>

            <?php if ($comments): ?>
                <div class="comments-list">
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment">
                            <div class="comment-avatar">
                                <?= strtoupper(substr($comment['commenter_name'], 0, 1)) ?>
                            </div>
                            <div class="comment-body">
                                <div class="comment-header">
                                    <span class="comment-author"><?= htmlspecialchars($comment['commenter_name']) ?></span>
                                    <span class="comment-date">
                                        <?= date('M j, Y \a\t g:i a', strtotime($comment['created_at'])) ?>
                                    </span>
                                </div>
                                <div class="comment-content">
                                    <?= nl2br(htmlspecialchars($comment['content'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-comments">
                    <p>No comments yet. Be the first to share your thoughts!</p>
                </div>
            <?php endif; ?>

            <div class="comment-form-container">
                <h3>Leave a Comment</h3>
                <form method="post" action="post.php?id=<?= $post['id'] ?>" class="comment-form">
                    <div class="form-group">
                        <label for="commenter_name">Your Name</label>
                        <input type="text" id="commenter_name" name="commenter_name" required 
                               placeholder="Enter your name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="comment_content">Your Comment</label>
                        <textarea id="comment_content" name="content" required 
                                 placeholder="Share your thoughts..." 
                                 class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Post Comment</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> My Blog. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
