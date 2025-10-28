<?php
require_once 'config/config.php';

$conn = (new Config())->connect();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // sanitize inputs
    $author = htmlspecialchars($_POST['author']);
    $email = htmlspecialchars($_POST['email']);
    $title = htmlspecialchars($_POST['title']);
    $content = htmlspecialchars($_POST['content']);

    // 1️⃣ Check if author already exists
    $stmt = $conn->prepare("SELECT id FROM authors WHERE name = :name");
    $stmt->execute([':name' => $author]);
    $authorData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($authorData) {
        // existing author
        $author_id = $authorData['id'];
    } else {
        // new author, insert into authors table
        $stmt = $conn->prepare("INSERT INTO authors (name, email) VALUES (:name, :email)");
        $stmt->execute([':name' => $author, ':email' => $email]);
        $author_id = $conn->lastInsertId(); // get the new author's ID
    }

    // 2️⃣ Insert post with author_id
    $stmt = $conn->prepare("INSERT INTO posts (author_id, title, content) VALUES (:author_id, :title, :content)");
    $stmt->execute([
        ':author_id' => $author_id,
        ':title' => $title,
        ':content' => $content
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create New Post - My Blog</title>
    <link rel="stylesheet" href="/php/blogsystem/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <header>
        <div class="container">
            <h1>Create New Post</h1>
        </div>
    </header>
    
    <nav>
        <div class="container">
            <ul>
                <li><a href="index.php">Home</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <form method="post" action="" class="post-form">
            <div class="form-group">
                <label for="author">Your Name</label>
                <input type="text" id="author" name="author" required 
                       placeholder="Enter your name" class="form-control">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required 
                       placeholder="Enter your email" class="form-control">
            </div>

            <div class="form-group">
                <label for="title">Post Title</label>
                <input type="text" id="title" name="title" required 
                       placeholder="Enter post title" class="form-control">
            </div>

            <div class="form-group">
                <label for="content">Post Content</label>
                <textarea id="content" name="content" required 
                          placeholder="Write your post content here..." 
                          class="form-control" rows="10"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Publish Post</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> My Blog. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
