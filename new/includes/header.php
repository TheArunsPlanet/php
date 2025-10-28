<?php
define('BASE_URL', '/php/new/');
include_once '../config/config.php';


$config = new Config();
$db = $config->getConnection();

$query = "SELECT * FROM header_settings WHERE id = 1";
$stmt = $db->prepare($query);
$stmt->execute();

$header_settings = $stmt->fetch(PDO::FETCH_ASSOC);

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- I want to update tile and h1 and description form database.-->
    <title><?= htmlspecialchars($header_settings['title'] ?? 'Default Title') ?></title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>
<header>
    <h1><?= htmlspecialchars($header_settings['logo'] ?? 'Default Logo') ?></h1>
    <nav>
        <ul>
            <li><a href="<?= BASE_URL ?>public/index.php">Home</a></li>
            <li><a href="<?= BASE_URL ?>public/about.php">About</a></li>
            <li><a href="<?= BASE_URL ?>public/contact.php">Contact</a></li>
            <li><a href="<?= BASE_URL ?>public/login.php">Login</a></li>
            <li><a href="<?= BASE_URL ?>public/register.php">Register</a></li>
        </ul>
    </nav>
</header>

