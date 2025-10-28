<?php
require_once '../config/config.php';

class User {
    public $name;
    public $phone;
    public $email;
    public $password;
    protected $conn;

    public function __construct($name = null, $phone = null, $email = null, $password = null) {
        $this->name = $name;
        $this->phone = $phone;
        $this->email = $email;
        $this->password = $password;

        // Get PDO connection
        $config = new Config();
        $this->conn = $config->getConnection();
    }

    // Register new user
    public function register() {
        // Check if email exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<p style='color:red;'>Email already registered.</p>";
            return false;
        }

        // Insert new user
        $stmt = $this->conn->prepare(
            "INSERT INTO users (name, phone, email, password) VALUES (:name, :phone, :email, :password)"
        );
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Registration successful!</p>";
            return true;
        } else {
            echo "<p style='color:red;'>Error during registration.</p>";
            return false;
        }
    }

    // Login user
    public function login() {
        $stmt = $this->conn->prepare("SELECT id, name, password FROM users WHERE phone = :phone");
        $stmt->bindParam(':phone', $this->phone);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($this->password, $user['password'])) {
                // Only start session if not already active
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['name'];
                $_SESSION['phone'] = $this->phone;
                echo "<p style='color:green;'>Login successful!</p>";
                return true;
            } else {
                echo "<p style='color:red;'>Invalid password.</p>";
                return false;
            }
        } else {
            echo "<p style='color:red;'>No account found with this phone number.</p>";
            return false;
        }
    }


    // Logout user
    public function logout() {
        // Only start session if not already active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Unset all session variables
        $_SESSION = [];
        // If session uses cookies, remove the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], isset($params['secure']) && $params['secure'], isset($params['httponly']) && $params['httponly']);
        }
        // Destroy the session
        session_destroy();
        // Redirect to public index
        header("Location: ../public/index.php");
        exit;
    }
}

class Supperadmin extends User {
    private $role = 'supperadmin';

    public function __construct($name = null, $phone = null, $email = null, $password = null) {
        parent::__construct($name, $phone, $email, $password); 
    }

    // Superadmin register method
    public function register() {
        // Check if email exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<p style='color:red;'>Email already registered.</p>";
            return false;
        }

        // Insert new user
        $stmt = $this->conn->prepare(
            "INSERT INTO users (name, phone, email, password, role) VALUES (:name, :phone, :email, :password, :role)"
        );
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':role', $this->role);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Registration successful!</p>";
            return true;
        } else {
            echo "<p style='color:red;'>Error during registration.</p>";
            return false;
        }
    }

    // Superadmin login method
    public function login() {
        $stmt = $this->conn->prepare("SELECT id, name, password, role FROM users WHERE phone = :phone AND role = :role");
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':role', $this->role);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($this->password, $admin['password'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['supperadmin_id'] = $admin['id'];
                $_SESSION['supperadmin_name'] = $admin['name'];
                $_SESSION['role'] = $this->role;
                echo "<p style='color:green;'>Superadmin login successful!</p>";
                return true;
            } else {
                echo "<p style='color:red;'>Invalid password for superadmin.</p>";
                return false;
            }
        } else {
            echo "<p style='color:red;'>No superadmin account found with this phone number.</p>";
            return false;
        }
    }
}