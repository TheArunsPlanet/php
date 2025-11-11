<?php 

include 'includes/header.php';
include 'models/posts.php';
?>

<h1>My Posts</h1>

<?php 
$posts = new Posts();
$response = $posts->getPosts($_SESSION['user_id']);

if ($response['success'] && !empty($response['posts'])) {
    echo '<table class="boxed-table">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Title</th>';
    echo '<th>Content</th>';
    // echo '<th>Created At</th>';
    // echo '<th>Updated At</th>';
    echo '<th>Actions</th>'; // New column for buttons
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($response['posts'] as $post) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($post['title']) . '</td>';
        echo '<td>' . htmlspecialchars($post['content']) . '</td>';
        // echo '<td>' . htmlspecialchars($post['created_at']) . '</td>';
        // echo '<td>' . htmlspecialchars($post['updated_at']) . '</td>';
        echo '<td>
                <a href="edit_post.php?id=' . $post['id'] . '" class="btn-edit">Edit</a>
                <a href="delete_post.php?id=' . $post['id'] . '" class="btn-delete" onclick="return confirm(\'Are you sure you want to delete this post?\');">Delete</a>
              </td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
} else {
    echo "<p>No posts found.</p>";
}
?>

<style>
/* Boxed table styling */
.boxed-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-family: Arial, sans-serif;
}

.boxed-table th, .boxed-table td {
    border: 2px solid #333;
    padding: 10px;
    text-align: left;
}

.boxed-table th {
    background-color: #3a3a3aff;
}

.boxed-table tr:nth-child(even) {
    background-color: #fafafa;
}

.boxed-table tr:hover {
    background-color: #e0f7fa;
}

/* Button styling */
.btn-edit, .btn-delete {
    text-decoration: none;
    padding: 5px 10px;
    margin-right: 5px;
    border-radius: 4px;
    color: #fff;
}

.btn-edit {
    background-color: #4CAF50; /* green */
}

.btn-delete {
    background-color: #f44336;
}
</style>

<?php include 'includes/footer.php'; ?>
