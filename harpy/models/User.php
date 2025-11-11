<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
require_once __DIR__ . '/../config/config.php';

class User {
    private $config;

    public function __construct() {
        $this->config = new Config();
    }

    /**
     * Check for duplicates in username, email, or phone.
     * Returns an array of error messages, empty if no duplicates.
     */
    public function checkDuplicates($username, $email, $phone) {
        $conn = $this->config->getConnection();
        $errors = [];

        try {
            // Check username
            $stmt = $conn->prepare("SELECT 1 FROM users WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            if ($stmt->fetch()) $errors[] = '⚠️ Username already exists.';

            // Check email
            $stmt = $conn->prepare("SELECT 1 FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            if ($stmt->fetch()) $errors[] = '⚠️ Email already registered.';

            // Check phone
            $stmt = $conn->prepare("SELECT 1 FROM users WHERE phone = :phone LIMIT 1");
            $stmt->execute(['phone' => $phone]);
            if ($stmt->fetch()) $errors[] = '⚠️ Phone number already registered.';

        } catch (PDOException $e) {
            $errors[] = '❌ Database error while checking duplicates: ' . $e->getMessage();
        }

        return $errors;
    }

    /**
     * Register a new user.
     */
    public function register($role, $username, $email, $phone, $password) {
        // First, check for duplicates at the programming level
        $duplicateErrors = $this->checkDuplicates($username, $email, $phone);
        if (!empty($duplicateErrors)) {
            return [
                'success' => false,
                'message' => implode(' ', $duplicateErrors)
            ];
        }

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
            // Safety net: handle any duplicates missed due to race conditions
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