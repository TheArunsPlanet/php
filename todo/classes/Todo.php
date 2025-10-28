<?php
require_once __DIR__ . '/Database.php';

class Todo {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function add($todo) {
        $stmt = $this->conn->prepare("INSERT INTO todos (todo, done) VALUES (?, 0)");
        $stmt->bind_param("s", $todo);
        $stmt->execute();
        $stmt->close();
    }

    public function done($id) {
        $stmt = $this->conn->prepare("UPDATE todos SET done = 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    // Undone the task
    public function undone($id) {
        $stmt = $this->conn->prepare("UPDATE todos SET done = 0 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM todos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function getAll() {
        $result = $this->conn->query("SELECT * FROM todos ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
