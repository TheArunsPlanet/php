<?php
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

// --- API KEY AUTHENTICATION ---

$headers = getallheaders();
$api_key = isset($headers['X-API-KEY']) ? trim($headers['X-API-KEY']) : null;

if (!$api_key) {
    http_response_code(400);
    echo json_encode(["message" => "Missing API key"]);
    exit;
}

// Check API key in database
$user_query = "SELECT id, username, role FROM api_clients WHERE api_key = :api_key LIMIT 1";
$user_stmt = $conn->prepare($user_query);
$user_stmt->bindParam(":api_key", $api_key);
$user_stmt->execute();
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized: Invalid API key"]);
    exit;
}

// Optionally check user role if needed (e.g. only admins allowed)
// if ($user['role'] !== 'super_admin') {
//     http_response_code(403);
//     echo json_encode(["message" => "Forbidden: Insufficient permissions"]);
//     exit;
// }

// --- END AUTHENTICATION ---

$query = "SELECT * FROM posts";
$stmt = $conn->prepare($query);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($results && count($results) > 0) {
    http_response_code(200);
    echo json_encode([
        "user" => [
            "id" => $user['id'],
            "username" => $user['username'],
            "role" => $user['role']
        ],
        "data" => $results
    ]);
} else {
    http_response_code(404);
    echo json_encode(["message" => "No records found"]);
}
?>
