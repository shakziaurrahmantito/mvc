<?php
class Auth {
    public static function check() {
        $headers = apache_request_headers();
        if (!isset($headers['Authorization'])) return false;
        $token = str_replace('Bearer ', '', $headers['Authorization']);
        return file_exists("../tokens/{$token}.txt");
    }

    public static function logout() {
        $headers = apache_request_headers();
        if (isset($headers['Authorization'])) {
            $token = str_replace('Bearer ', '', $headers['Authorization']);
            if (file_exists("../tokens/{$token}.txt")) {
                unlink("../tokens/{$token}.txt");
            }
        }
    }
}
