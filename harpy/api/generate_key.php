<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include __DIR__ . '/../config/config.php';

$config = new Config();
$conn = $config->getConnection();

if (!$conn) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit;
}

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized. Please log in first."]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if API key already exists
$query = "SELECT api_key FROM api_clients WHERE id = :user_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result && !empty($result['api_key'])) {
    // API key already exists, return it
    $api_key = $result['api_key'];
    http_response_code(200);
    echo json_encode([
        "message" => "API key retrieved successfully",
        "api_key" => $api_key
    ]);
} else {
    // No API key exists yet, generate a new one
    $api_key = bin2hex(random_bytes(32));

    // Store the new API key in the database
    $updateQuery = "UPDATE api_clients SET api_key = :api_key, updated_at = NOW() WHERE id = :user_id";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bindParam(':api_key', $api_key);
    $updateStmt->bindParam(':user_id', $user_id);

    if ($updateStmt->execute()) {
        http_response_code(200);
        echo json_encode([
            "message" => "API key generated successfully",
            "api_key" => $api_key
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to generate API key"]);
    }
}
?>
