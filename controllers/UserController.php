<?php
require_once '../models/User.php';
require_once '../utils/Auth.php';

class UserController {
    public function register() {
        $data = json_decode(file_get_contents("php://input"), true);
        $user = new User();
        $result = $user->register($data);
        echo json_encode($result);
    }

    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        $user = new User();
        $result = $user->login($data);
        echo json_encode($result);
    }

    public function logout() {
        Auth::logout();
        echo json_encode(['message' => 'Logged out']);
    }
}
