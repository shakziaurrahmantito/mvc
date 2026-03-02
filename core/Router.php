<?php
class Router {
    public static function route($uri, $method) {
        require_once '../routes/api.php';
        $found = false;
        foreach ($routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $method) {
                $controller     = new $route['controller'];
                call_user_func([$controller, $route['action']]);
                $found          = true;
                break;
            }
        }
        if (!$found) {
            http_response_code(404);
            echo json_encode(['error' => 'Route not found']);
        }
    }
}
