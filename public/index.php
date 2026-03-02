<?php

require_once '../core/Router.php';
$scriptName 	= dirname($_SERVER['SCRIPT_NAME']);
$uri 			= strtok($_SERVER['REQUEST_URI'], '?');
$relativeUri 	= '/' . trim(str_replace($scriptName, '', $uri), '/');
$method 		= $_SERVER["REQUEST_METHOD"];

Router::route($relativeUri, $method);
