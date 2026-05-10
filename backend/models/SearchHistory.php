<?php
// Search History model

class SearchHistory {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getByUser($userId, $limit = 20) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM search_history WHERE user_id = ? ORDER BY searched_at DESC LIMIT ?"
        );
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($userId, $query) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO search_history (user_id, query) VALUES (?, ?)"
        );
        
        $stmt->execute([$userId, $query]);
        
        return [
            'id' => $this->pdo->lastInsertId(),
            'user_id' => $userId,
            'query' => $query,
            'searched_at' => date('Y-m-d H:i:s')
        ];
    }
    
    public function delete($id, $userId) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM search_history WHERE id = ? AND user_id = ?"
        );
        
        return $stmt->execute([$id, $userId]);
    }
    
    public function deleteAll($userId) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM search_history WHERE user_id = ?"
        );
        
        return $stmt->execute([$userId]);
    }
}
?>
