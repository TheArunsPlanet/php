<?php 

// 1️⃣ Interface: defines a contract (any class that implements it MUST have login() & logout())
interface Loggable {
    public function login();
    public function logout();
}

// 2️⃣ Trait: reusable functionality that can be added to any class
trait Logger {
    public function logAction($message) {
        echo "[LOG]: $message<br>";
    }
}

// 3️⃣ Abstract class: base template that other classes extend
abstract class Person {
    protected $name;
    protected $email;
    protected $phone;

    public function __construct($name, $email, $phone) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    // Abstract method — must be implemented in child classes
    abstract public function getContactInfo();
}

// 4️⃣ User class: extends Person, implements Loggable, and uses Logger trait
class User extends Person implements Loggable {
    use Logger; // adds logAction() method

    // Static property and method to track user count
    private static $userCount = 0;

    public function __construct($name, $email, $phone) {
        parent::__construct($name, $email, $phone);
        self::$userCount++;
    }

    // Required by Loggable interface
    public function login() {
        $this->logAction("User {$this->email} logged in");
        return "<span style='color:green;'>{$this->email} logged in</span><br>";
    }

    // Required by Loggable interface
    public function logout() {
        $this->logAction("User {$this->email} logged out");
        return "<span style='color:red;'>{$this->email} logged out</span><br>";
    }

    // Implementation of abstract method
    public function getContactInfo() {
        return "Name: {$this->name}, Email: {$this->email}, Phone: {$this->phone}";
    }

    // Static method to show how many users were created
    public static function getUserCount() {
        return self::$userCount;
    }

    // Getters & setters
    public function getName() { return $this->name; }
    public function setName($name) { $this->name = $name; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getPhone() { return $this->phone; }
    public function setPhone($phone) { $this->phone = $phone; }
}

// 5️⃣ Admin class: inherits from User
class Admin extends User {
    private $role;

    public function __construct($name, $email, $phone, $role) {
        parent::__construct($name, $email, $phone);
        $this->role = $role;
    }

    public function getRole() {
        return $this->role;
    }

    // Override login() method (polymorphism)
    public function login() {
        $this->logAction("Admin {$this->getEmail()} logged in with role {$this->role}");
        return "<strong>Admin {$this->getEmail()} logged in with role: {$this->role}</strong><br>";
    }
}

// 👤 Regular user
$newUser = new User("Arun", "Arun@gmail.com", 9999999999);
echo $newUser->login();
echo $newUser->logout();
echo $newUser->getContactInfo() . "<br>";

echo "<hr>";

// 👑 Admin user
$admin = new Admin("Kumar", "admin@gmail.com", 8888888888, "Super Admin");
echo $admin->login();
echo $admin->logout();
echo "Role: " . $admin->getRole() . "<br>";

echo "<hr>";

// 🧮 Show how many User objects were created
echo "Total users created: " . User::getUserCount();

?>
