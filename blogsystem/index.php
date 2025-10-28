<?php
require_once 'classes/Author.php';
require_once 'classes/Post.php';
require_once 'classes/Comment.php';
require_once 'config/config.php';

$conn = (new Config())->connect();

$posts = $conn->query("
    SELECT posts.*, authors.name AS author_name
    FROM posts
    JOIN authors ON posts.author_id = authors.id
    ORDER BY posts.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog - Home</title>
    <link rel="stylesheet" href="/php/blogsystem/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div>
                    <h1>My Blog</h1>
                    <p class="tagline">Sharing thoughts and ideas</p>
                </div>
                <a href="new_post.php" class="btn btn-primary new-post-btn">
                    <span>+</span> New Post
                </a>
            </div>
        </div>
    </header>
    
    <nav>
        <div class="container">
            <ul>
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="new_post.php">New Post</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <?php if (empty($posts)): ?>
            <div class="no-posts">
                <div class="empty-state">
                    <div class="empty-state-icon">📝</div>
                    <h2>No Posts Yet</h2>
                    <p>Be the first to share your thoughts with the community!</p>
                    <a href="new_post.php" class="btn btn-primary">Create Your First Post</a>
                </div>
            </div>
        <?php else: ?>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <div class="post-content">
                            <h2 class="post-title">
                                <a href="post.php?id=<?= $post['id'] ?>">
                                    <?= htmlspecialchars($post['title']) ?>
                                </a>
                            </h2>
                            <div class="post-excerpt">
                                <?= nl2br(htmlspecialchars(substr($post['content'], 0, 200) . (strlen($post['content']) > 200 ? '...' : ''))) ?>
                            </div>
                            <div class="post-meta">
                                <span class="post-author">By <?= htmlspecialchars($post['author_name']) ?></span>
                                <span class="post-date"><?= date('F j, Y', strtotime($post['created_at'])) ?></span>
                            </div>
                            <div class="post-actions">
                                <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-outline read-more">
                                    Read Full Post <span>→</span>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> My Blog. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
