<?php
require_once '../controllers/UserController.php';

$routes = [
    ['uri' => '/register', 'method' => 'POST', 'controller' => 'UserController', 'action' => 'register'],
    ['uri' => '/login', 'method' => 'POST', 'controller' => 'UserController', 'action' => 'login'],
    ['uri' => '/logout', 'method' => 'POST', 'controller' => 'UserController', 'action' => 'logout'],
];