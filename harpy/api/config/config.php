<?php

class Config
{
    // Database configuration
    private $host = "localhost";
    private $db_name = "harpy";
    private $username = "arun";
    private $password = "root";
    public $conn;

    // JWT Configuration
    public $jwt_secret = "your_jwt_secret_key_here"; // Change this to a secure random string
    public $jwt_algorithm = 'HS256';

    public function getConnection()
    {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e) {
            echo "Connection error: " . $e->getMessage();
            return null;
        }
    }

    public function getJwtSecret() {
        return $this->jwt_secret;
    }

    public function getJwtAlgorithm() {
        return $this->jwt_algorithm;
    }
}

// Create a global configuration instance
$config = new Config();
