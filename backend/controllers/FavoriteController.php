<?php
// Favorite controller

class FavoriteController {
    private $favoriteModel;
    
    public function __construct($pdo) {
        $this->favoriteModel = new Favorite($pdo);
    }
    
    /**
     * Get all favorites for logged user
     * GET /favorites
     */
    public function index() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $favorites = $this->favoriteModel->getByUser($userId);
            Response::success($favorites, 'Favorites retrieved successfully');
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
    
    /**
     * Add new favorite
     * POST /favorites
     * Body: { "location": "Luanda" }
     */
    public function store() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!$data || !isset($data['location'])) {
                Response::error('Location is required', 400);
                return;
            }
            
            $favorite = $this->favoriteModel->create($userId, $data['location']);
            Response::success($favorite, 'Favorite added successfully', 201);
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 400);
        }
    }
    
    /**
     * Delete favorite
     * DELETE /favorites/:id
     */
    public function destroy() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            // Get ID from URL
            $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $parts = explode('/', $uri);
            $id = end($parts);
            
            if (!$id || !is_numeric($id)) {
                Response::error('Invalid favorite ID', 400);
                return;
            }
            
            $result = $this->favoriteModel->delete($id, $userId);
            
            if ($result) {
                Response::success(null, 'Favorite removed successfully');
            } else {
                Response::error('Favorite not found', 404);
            }
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
}
?>
