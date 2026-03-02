<?php
class Database {
    public static function connect() {
        $host   = 'localhost';
        $db     = 'support_system';
        $user   = 'root';
        $pass   = 'root';
        $dsn    = "mysql:host=$host;dbname=$db;charset=utf8mb4";
        try {
            return new PDO($dsn, $user, $pass);
        } catch (PDOException $e) {
            die(json_encode(['error' => $e->getMessage()]));
        }
    }
}
