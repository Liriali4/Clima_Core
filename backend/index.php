<?php
// Entry point for the Weather Forecast API

session_start();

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
require_once 'controllers/FavoriteController.php';
require_once 'controllers/SearchHistoryController.php';
require_once 'controllers/ExportController.php';
require_once 'services/AuthService.php';
require_once 'services/WeatherService.php';
require_once 'models/User.php';
require_once 'models/Favorite.php';
require_once 'models/SearchHistory.php';
require_once 'utils/Response.php';
require_once 'utils/PdfGenerator.php';
require_once 'middlewares/AuthMiddleware.php';

// Get request method and URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Helper function to check auth
function requireAuth() {
    $middleware = new AuthMiddleware();
    return $middleware->handle();
}

// Load routes
require_once 'routes/web.php';
handleRoutes($method, $uri, $pdo);
?>