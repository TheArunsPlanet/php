<?php
// Load Composer's autoloader
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../config/config.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class ApiClients {
    private $jwtSecret;
    private $jwtAlgorithm = 'HS256';
    private $config;

    public function __construct() {
        $this->config = new Config();
        $this->jwtSecret = getenv('JWT_SECRET') ?: 'your-secret-key-here';
    }

    /**
     * Check for duplicates in username, email, or phone.
     * Returns an array of error messages, empty if no duplicates.
     */
    public function checkDuplicates($username, $email, $phone) {
        $conn = $this->config->getConnection();
        $errors = [];

        try {
            $stmt = $conn->prepare("
                SELECT username, email, phone
                FROM api_clients
                WHERE username = :username OR email = :email OR phone = :phone
            ");

            $stmt->execute([
                'username' => $username,
                'email' => $email,
                'phone' => $phone
            ]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row['username'] === $username) $errors[] = '⚠️ Username already exists.';
                if ($row['email'] === $email)       $errors[] = '⚠️ Email already registered.';
                if ($row['phone'] === $phone)       $errors[] = '⚠️ Phone number already registered.';
            }

        } catch (PDOException $e) {
            $errors[] = '❌ Database error while checking duplicates: ' . $e->getMessage();
        }

        return $errors;
    }


    /**
     * Register a new user.
     */
    public function register($role, $username, $email, $phone, $password) {
        // Input validation
        if (empty($username) || empty($email) || empty($phone) || empty($password)) {
            return [
                'success' => false,
                'message' => '⚠️ All fields are required.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => '⚠️ Invalid email format.'
            ];
        }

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
                INSERT INTO api_clients (role, username, email, phone, password_hash)
                VALUES (:role, :username, :email, :phone, :password_hash)
            ");

            $stmt->execute([
                'role' => $role,
                'username' => $username,
                'email' => $email,
                'phone' => $phone,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT)
            ]);


            $userId = $conn->lastInsertId();
            $token = $this->generateToken($userId, $role);
            
            return [
                'success' => true,
                'message' => '✅ Registration successful!',
                'data' => [
                    'token' => $token,
                    'user_id' => $userId,
                    'expires_in' => 3600 // 1 hour in seconds
                ]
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

    /**
     * Generate JWT token for authenticated user
     */
    private function generateToken($userId, $role) {
        $payload = [
            'iss' => $_SERVER['HTTP_HOST'] ?? 'harpy-api',
            'sub' => $userId,
            'role' => $role,
            'iat' => time(),
            'exp' => time() + 3600 // 1 hour expiry
        ];

        return JWT::encode($payload, $this->jwtSecret, $this->jwtAlgorithm);
    }

    /**
     * Validate JWT token
     */
    public function validateToken($token) {
        try {
            $decoded = JWT::decode($token, new Key($this->jwtSecret, $this->jwtAlgorithm));
            return [
                'success' => true,
                'data' => [
                    'user_id' => $decoded->sub,
                    'role' => $decoded->role
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => '❌ Invalid or expired token: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Login user and return JWT token
     */
    public function login($phone, $password) {
        // Input validation
        if (empty($phone) || empty($password)) {
            return [
                'success' => false,
                'message' => '⚠️ Phone and password are required.'
            ];
        }

        $conn = $this->config->getConnection();

        try {
            $stmt = $conn->prepare("SELECT * FROM api_clients WHERE phone = :phone");
            $stmt->execute(['phone' => $phone]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check if user exists and has a password
            if (!$user || !isset($user['password_hash'])) {
                return [
                    'success' => false,
                    'message' => '❌ Invalid phone or password.'
                ];
            }

            if (password_verify($password, $user['password_hash'])) {
                // Generate JWT token
                $token = $this->generateToken($user['id'], $user['role']);
    
                // Remove sensitive data before returning
                unset($user['password_hash']);
    
                return [
                    'success' => true,
                    'message' => '✅ Login successful',
                    'api_client' => $user,
                    'super_admin' => ($user['role'] === 'admin' || $user['role'] === 'super_admin'),
                    'token' => $token,
                    'expires_in' => 3600 // 1 hour in seconds
                ];
            }


            return [
                'success' => false,
                'message' => '❌ Invalid phone number or password.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }
}