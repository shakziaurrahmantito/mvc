<?php
require_once '../config/database.php';

class User {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function register($data) {
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $hashed = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt->execute([$data['name'], $data['email'], $hashed, $data['role'] ?? 'agent']);
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function login($data) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($data['password'], $user['password_hash'])) {
            $token = bin2hex(random_bytes(16));
            file_put_contents("../tokens/{$token}.txt", $user['id']);
            return ['token' => $token];
        }
        return ['error' => 'Invalid credentials'];
    }
}
