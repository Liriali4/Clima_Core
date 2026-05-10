<?php
// Search History controller

class SearchHistoryController {
    private $historyModel;
    
    public function __construct($pdo) {
        $this->historyModel = new SearchHistory($pdo);
    }
    
    /**
     * Get search history for logged user
     * GET /history
     */
    public function index() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20;
            $history = $this->historyModel->getByUser($userId, $limit);
            
            Response::success($history, 'History retrieved successfully');
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
    
    /**
     * Add search to history
     * POST /history
     * Body: { "query": "Luanda" }
     */
    public function store() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!$data || !isset($data['query'])) {
                Response::error('Query is required', 400);
                return;
            }
            
            $history = $this->historyModel->create($userId, $data['query']);
            Response::success($history, 'Search saved to history', 201);
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 400);
        }
    }
    
    /**
     * Delete specific history entry
     * DELETE /history/:id
     */
    public function destroy() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $parts = explode('/', $uri);
            $id = end($parts);
            
            if (!$id || !is_numeric($id)) {
                Response::error('Invalid history ID', 400);
                return;
            }
            
            $result = $this->historyModel->delete($id, $userId);
            
            if ($result) {
                Response::success(null, 'History entry removed successfully');
            } else {
                Response::error('History entry not found', 404);
            }
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
    
    /**
     * Clear all history
     * DELETE /history
     */
    public function clear() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $this->historyModel->deleteAll($userId);
            Response::success(null, 'History cleared successfully');
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
}
?>
