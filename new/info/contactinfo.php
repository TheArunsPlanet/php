<?php
include_once __DIR__ . '/../config/config.php';

class Contactinfo
{
    private $db;

    public function __construct()
    {
        $config = new Config();
        $this->db = $config->getConnection(); // PDO connection
    }

    public function insertContactinfo($name, $email, $subject, $message)
    {
        $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
        $stmt = $this->db->prepare($query);
        
        try {
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message
            ]);
            return true;
        } catch (PDOException $e) {
            // optional: log the error
            return false;
        }
    }
}
