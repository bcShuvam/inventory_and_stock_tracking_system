<?php
session_start();

// Include app configuration
require_once __DIR__ . '/../config/app.php';

// Include helpers
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/image.php';

// Get route from URL
$route = $_GET['route'] ?? '';

// Load routes
$routes = require_once __DIR__ . '/../routes/web.php';

// Check if route exists
if (!array_key_exists($route, $routes)) {
    http_response_code(404);
    echo "Page not found";
    exit;
}

// Parse controller and method
$controllerAction = $routes[$route];
list($controllerName, $method) = explode('@', $controllerAction);

// Include controller
$controllerPath = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerPath)) {
    http_response_code(404);
    echo "Controller not found";
    exit;
}

require_once $controllerPath;

// Create controller instance and call method
$controller = new $controllerName();
if (!method_exists($controller, $method)) {
    http_response_code(404);
    echo "Method not found";
    exit;
}

$controller->$method();
?>