<?php
// Entry point for the Weather Forecast API

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:4200');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/WeatherController.php';
require_once 'services/AuthService.php';
require_once 'services/WeatherService.php';
require_once 'models/User.php';
require_once 'utils/Response.php';

// Get request method and URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Route dispatcher
switch ($uri) {
    // Auth routes
    case '/api/register':
    case '/register':
        if ($method === 'POST') {
            $controller = new AuthController($pdo);
            $controller->register();
        }
        break;
    
    case '/api/login':
    case '/login':
        if ($method === 'POST') {
            $controller = new AuthController($pdo);
            $controller->login();
        }
        break;
    
    case '/api/user':
    case '/user':
        if ($method === 'GET') {
            $controller = new AuthController($pdo);
            $controller->profile();
        }
        break;
    
    // Weather routes
    case '/api/weather/current':
    case '/weather/current':
        if ($method === 'GET') {
            $controller = new WeatherController();
            $controller->current();
        }
        break;
    
    case '/api/weather/forecast':
    case '/weather/forecast':
        if ($method === 'GET') {
            $controller = new WeatherController();
            $controller->forecast();
        }
        break;
    
    case '/api/weather/search':
    case '/weather/search':
        if ($method === 'GET') {
            $controller = new WeatherController();
            $controller->search();
        }
        break;
    
    case '/':
        echo json_encode([
            'message' => 'Weather Forecast API',
            'status' => 'running',
            'version' => '1.0.0',
            'endpoints' => [
                'auth' => [
                    'POST /register',
                    'POST /login',
                    'GET /user'
                ],
                'weather' => [
                    'GET /weather/current?city=Luanda',
                    'GET /weather/forecast?city=Luanda&days=5',
                    'GET /weather/search?q=Luan'
                ]
            ]
        ]);
        break;
    
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        break;
}
?>