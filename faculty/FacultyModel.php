<?php
class FacultyModel {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli('localhost', 'root', '', 'school_db');
        if ($this->conn->connect_error) die("Connection failed.");
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM faculty ORDER BY id DESC");
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM faculty WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO faculty (first_name, middle_name, last_name, age, gender, address, position, salary) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssd", $data['first_name'], $data['middle_name'], $data['last_name'], $data['age'], $data['gender'], $data['address'], $data['position'], $data['salary']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE faculty SET first_name=?, middle_name=?, last_name=?, age=?, gender=?, address=?, position=?, salary=? WHERE id=?");
        $stmt->bind_param("sssisssdi", $data['first_name'], $data['middle_name'], $data['last_name'], $data['age'], $data['gender'], $data['address'], $data['position'], $data['salary'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM faculty WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>