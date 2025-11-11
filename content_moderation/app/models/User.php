<?php
require_once __DIR__ . '/../config/config.php';

class User {
    private $config;

    public function __construct() {
        $this->config = new Config();
    }

    public function register($role, $username, $email, $phone, $password) {
        $conn = $this->config->getConnection();

        try {
            $stmt = $conn->prepare("
                INSERT INTO users (role, username, email, phone, password)
                VALUES (:role, :username, :email, :phone, :password)
            ");

            $stmt->execute([
                'role' => $role,
                'username' => $username,
                'email' => $email,
                'phone' => $phone,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            return [
                'success' => true,
                'message' => '✅ Registration successful!'
            ];

        } catch (PDOException $e) {
            // Handle duplicate entries and other DB errors
            if ($e->getCode() == 23000) {
                $msg = $e->getMessage();

                if (str_contains($msg, 'username')) {
                    $error = '⚠️ Username already exists.';
                } elseif (str_contains($msg, 'email')) {
                    $error = '⚠️ Email already registered.';
                } elseif (str_contains($msg, 'phone')) {
                    $error = '⚠️ Phone number already registered.';
                } else {
                    $error = '⚠️ Duplicate entry detected.';
                }

                return [
                    'success' => false,
                    'message' => $error
                ];
            }

            // Other database errors
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }

    public function login($phone, $password) {
        $conn = $this->config->getConnection();

        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE phone = :phone");
            $stmt->execute(['phone' => $phone]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                return [
                    'success' => true,
                    'user' => $user
                ];
            }

            return [
                'success' => false,
                'message' => 'Invalid phone number or password.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }
}
