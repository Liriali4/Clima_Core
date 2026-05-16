<?php
// Web routes

function handleRoutes($method, $uri, $pdo) {
    switch ($uri) {
        // ========================================
        // PUBLIC ROUTES
        // ========================================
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

        case '/api/auth/change-password':
        case '/change-password':
            requireAuth();
            if ($method === 'POST') {
                $controller = new AuthController($pdo);
                $controller->changePassword();
            }
            break;
        
        // ========================================
        // PROTECTED ROUTES - USER
        // ========================================
        case '/api/user':
        case '/user':
            requireAuth();
            if ($method === 'GET') {
                $controller = new AuthController($pdo);
                $controller->profile();
            } elseif ($method === 'PUT') {
                $controller = new AuthController($pdo);
                $controller->updateProfile();
            }
            break;
        
        // ========================================
        // PROTECTED ROUTES - WEATHER
        // ========================================
        case '/api/weather/current':
        case '/weather/current':
            requireAuth();
            if ($method === 'GET') {
                $controller = new WeatherController();
                $controller->current();
            }
            break;
        
        case '/api/weather/forecast':
        case '/weather/forecast':
            requireAuth();
            if ($method === 'GET') {
                $controller = new WeatherController();
                $controller->forecast();
            }
            break;
        
        case '/api/weather/search':
        case '/weather/search':
            requireAuth();
            if ($method === 'GET') {
                $controller = new WeatherController();
                $controller->search();
            }
            break;
        
        // ========================================
        // PROTECTED ROUTES - FAVORITES
        // ========================================
        case '/api/favorites':
        case '/favorites':
            requireAuth();
            $controller = new FavoriteController($pdo);
            if ($method === 'GET') {
                $controller->index();
            } elseif ($method === 'POST') {
                $controller->store();
            }
            break;
        
        // ========================================
        // PROTECTED ROUTES - HISTORY
        // ========================================
        case '/api/history':
        case '/history':
            requireAuth();
            $controller = new SearchHistoryController($pdo);
            if ($method === 'GET') {
                $controller->index();
            } elseif ($method === 'POST') {
                $controller->store();
            } elseif ($method === 'DELETE') {
                $controller->clear();
            }
            break;
        
        // ========================================
        // PROTECTED ROUTES - EXPORT
        // ========================================
        case '/api/export/report/pdf':
        case '/export/report/pdf':
            requireAuth();
            if ($method === 'GET') {
                $controller = new ExportController($pdo);
                $controller->exportWeatherReportPDF();
            }
            break;

        // ========================================
        // ADMIN ROUTES
        // ========================================
        case '/api/admin/users':
        case '/admin/users':
            requireAuth();
            if ($method === 'GET') {
                $controller = new AuthController($pdo);
                $controller->users();
            }
            break;
        
        // ========================================
        // HOME
        // ========================================
        case '/':
            echo json_encode([
                'message' => 'Weather Forecast API',
                'status' => 'running',
                'version' => '1.0.0',
                'endpoints' => [
                    'auth' => [
                        'POST /register',
                        'POST /login',
                        'POST /auth/change-password (protected)',
                        'GET /user (protected)'
                    ],
                    'weather' => [
                        'GET /weather/current?city=Luanda (protected)',
                        'GET /weather/forecast?city=Luanda&days=5 (protected)',
                        'GET /weather/search?q=Luan (protected)'
                    ],
                    'favorites' => [
                        'GET /favorites (protected)',
                        'POST /favorites (protected)',
                        'DELETE /favorites/:id (protected)'
                    ],
                    'history' => [
                        'GET /history (protected)',
                        'POST /history (protected)',
                        'DELETE /history (protected - clear all)',
                        'DELETE /history/:id (protected)'
                    ],
                    'admin' => [
                        'GET /admin/users (protected, admin only)'
                    ],
                    'export' => [
                        'GET /export/report/pdf?city=Luanda (protected)'
                    ]
                ]
            ]);
            break;
        
        // ========================================
        // DELETE ROUTES (with ID)
        // ========================================
        default:
            // Handle PUT /admin/users/:id/role
            if (preg_match('#^/(?:api/)?admin/users/(\d+)/role$#', $uri, $matches)) {
                requireAuth();
                if ($method === 'PUT') {
                    $controller = new AuthController($pdo);
                    $controller->updateUserRole($matches[1]);
                    return;
                }
            }
            // Handle DELETE /admin/users/:id
            if (preg_match('#^/(?:api/)?admin/users/(\d+)$#', $uri, $matches)) {
                requireAuth();
                if ($method === 'DELETE') {
                    $controller = new AuthController($pdo);
                    $controller->deleteUser($matches[1]);
                    return;
                }
            }
            // Handle DELETE /favorites/:id
            if (preg_match('#^/(?:api/)?favorites/(\d+)$#', $uri, $matches)) {
                requireAuth();
                if ($method === 'DELETE') {
                    $controller = new FavoriteController($pdo);
                    $controller->destroy();
                    return;
                }
            }
            // Handle DELETE /history/:id
            if (preg_match('#^/(?:api/)?history/(\d+)$#', $uri, $matches)) {
                requireAuth();
                if ($method === 'DELETE') {
                    $controller = new SearchHistoryController($pdo);
                    $controller->destroy();
                    return;
                }
            }
            http_response_code(404);
            echo json_encode(['error' => 'Route not found']);
            break;
    }
}
?>
