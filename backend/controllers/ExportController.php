<?php
// Export controller

class ExportController {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Export favorites to CSV
     * GET /export/favorites/csv
     */
    public function exportFavoritesCSV() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $favoriteModel = new Favorite($this->pdo);
            $favorites = $favoriteModel->getByUser($userId);
            
            // Set headers for CSV download
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="favorites_' . date('Y-m-d') . '.csv"');
            
            // Create output stream
            $output = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8 support
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Add headers
            fputcsv($output, ['ID', 'Location', 'Created At']);
            
            // Add data
            foreach ($favorites as $favorite) {
                fputcsv($output, [
                    $favorite['id'],
                    $favorite['location'],
                    $favorite['created_at']
                ]);
            }
            
            fclose($output);
            exit;
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
    
    /**
     * Export search history to CSV
     * GET /export/history/csv
     */
    public function exportHistoryCSV() {
        try {
            $userId = AuthMiddleware::getUserId();
            
            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }
            
            $historyModel = new SearchHistory($this->pdo);
            $history = $historyModel->getByUser($userId, 1000); // Export all
            
            // Set headers for CSV download
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="search_history_' . date('Y-m-d') . '.csv"');
            
            // Create output stream
            $output = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8 support
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Add headers
            fputcsv($output, ['ID', 'Query', 'Searched At']);
            
            // Add data
            foreach ($history as $item) {
                fputcsv($output, [
                    $item['id'],
                    $item['query'],
                    $item['searched_at']
                ]);
            }
            
            fclose($output);
            exit;
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
}
?>
