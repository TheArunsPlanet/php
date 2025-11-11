<?php
header("Content-Type: application/json; charset=UTF-8");

$apiUrl = 'http://localhost/php/harpy/api/access/posts';
$apiKey = '1e6b37d088057193f6ed1fcdf69dd4043371c74b05ed84b301021616e26b0057';

// Initialize cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $apiKey"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute request
$response = curl_exec($ch);

// Check for errors
if ($response === false) {
    http_response_code(500);
    echo json_encode([
        "error" => "Failed to fetch posts from Harpy API",
        "details" => curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

// Close connection
curl_close($ch);

// Decode and print posts
$postsData = json_decode($response, true);

if (!isset($postsData['posts'])) {
    http_response_code(500);
    echo json_encode([
        "error" => "Invalid response structure from Harpy API"
    ]);
    exit;
}

$posts = $postsData['posts'];

foreach ($posts as $post) {
    echo "Post ID: " . $post['id'] . "\n";
    echo "Title: " . $post['title'] . "\n";
    echo "Content: " . $post['content'] . "\n\n";
}
?>
