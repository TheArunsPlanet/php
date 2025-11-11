<?php
require __DIR__ . '/vendor/autoload.php';
use Firebase\JWT\JWT;

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Dummy user data (you can replace this with a database query)
$user = [
    "id" => 1,
    "username" => "john",
    "password" => "1234"
];

$SECRET_KEY = "mysecret123"; // Store safely (e.g., in .env file)

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input["username"]) || !isset($input["password"])) {
    http_response_code(400);
    echo json_encode(["message" => "Username and password required"]);
    exit;
}

if ($input["username"] === $user["username"] && $input["password"] === $user["password"]) {
    $payload = [
        "id" => $user["id"],
        "username" => $user["username"],
        "iat" => time(),
        "exp" => time() + 3600 // expires in 1 hour
    ];

    $jwt = JWT::encode($payload, $SECRET_KEY, 'HS256');
    echo json_encode(["message" => "Login successful", "token" => $jwt]);
} else {
    http_response_code(401);
    echo json_encode(["message" => "Invalid credentials"]);
}
?>
