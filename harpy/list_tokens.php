<?php
require_once '/var/www/html/php/harpy/admin/access/jwthandles.php';

// Initialize DB
JWTHandler::initDB();

// Get all tokens
$tokens = JWTHandler::getAllTokens();

if (!$tokens) {
    echo "No tokens found.\n";
    exit;
}

// Display each token
foreach ($tokens as $t) {
    echo "ID: " . $t['id'] . "\n";
    echo "Key Name: " . $t['key_name'] . "\n";
    echo "JWT Key: " . $t['jwt_key'] . "\n";
    echo "Token: " . $t['token'] . "\n";
    echo "Expiry Date: " . $t['expiry_date'] . "\n";
    echo "Permissions: " . $t['permissions'] . "\n";
    echo "Created At: " . $t['created_at'] . "\n";
    echo "---------------------------\n";
}
