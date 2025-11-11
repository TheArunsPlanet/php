<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'config.php';
require __DIR__ . '/vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Secret key (same as in login.php)
$SECRET_KEY = "mysecret123";

// Check for JWT in the Authorization header
$headers = getallheaders();
if (!isset($headers['Authorization'])) {
    http_response_code(401);
    echo json_encode(["message" => "Authorization header missing"]);
    exit;
}

list($type, $token) = explode(" ", $headers['Authorization'], 2);

if (strcasecmp($type, 'Bearer') != 0) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid token type"]);
    exit;
}

// Verify JWT
try {
    $decoded = JWT::decode($token, new Key($SECRET_KEY, 'HS256'));
} catch (Exception $e) {
    http_response_code(403);
    echo json_encode(["message" => "Invalid or expired token"]);
    exit;
}

// If we reach here, token is valid — continue with DB query
require_once 'config.php';
$config = new Config();
$conn = $config->getConnection();

if (!$conn) {
    echo json_encode(["message" => "Database connection failed"]);
    exit;
}

$query = "SELECT * FROM posts";
$stmt = $conn->prepare($query);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(["user" => $decoded, "posts" => $posts]);
?>
