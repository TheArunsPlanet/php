<?php 

include 'includes/header.php';
include 'models/posts.php';

$massage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];
    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');
    
    $posts = new Posts();
    $result = $posts->create($title, $content, $user_id);
    
    if ($result['success']) {
        $massage = 'Post created successfully';
    } else {
        $massage = 'Error: ' . $result['message'];
    }
}
?>

<div class="main-content">
    <div class="card">
        <h1 class="page-title">Create New Post</h1>
        
        <form action="create.php" method="post" class="form-container">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="Enter post title" required>
            </div>
            
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" class="form-control" rows="6" placeholder="Write your post content here..." required></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">Create Post</button>
                <a href="allposts.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>