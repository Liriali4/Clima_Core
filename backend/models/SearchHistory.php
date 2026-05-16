<?php
// Search History model

class SearchHistory {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getByUser($userId, $limit = 20) {
        $limit = (int) $limit;
        $stmt = $this->pdo->prepare(
            "SELECT * FROM search_history WHERE user_id = ? ORDER BY searched_at DESC LIMIT $limit"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($userId, $query) {
        // Normalize query for comparison
        $normalizedQuery = trim($query);

        // Check if this query already exists for this user
        $stmt = $this->pdo->prepare(
            "SELECT id FROM search_history WHERE user_id = ? AND LOWER(query) = LOWER(?)"
        );
        $stmt->execute([$userId, $normalizedQuery]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update searched_at timestamp
            $stmt = $this->pdo->prepare(
                "UPDATE search_history SET searched_at = NOW() WHERE id = ?"
            );
            $stmt->execute([$existing['id']]);

            return [
                'id' => $existing['id'],
                'user_id' => $userId,
                'query' => $normalizedQuery,
                'searched_at' => date('Y-m-d H:i:s')
            ];
        }

        // Insert new entry
        $stmt = $this->pdo->prepare(
            "INSERT INTO search_history (user_id, query) VALUES (?, ?)"
        );
        $stmt->execute([$userId, $normalizedQuery]);

        return [
            'id' => $this->pdo->lastInsertId(),
            'user_id' => $userId,
            'query' => $normalizedQuery,
            'searched_at' => date('Y-m-d H:i:s')
        ];
    }
    
    public function delete($id, $userId) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM search_history WHERE id = ? AND user_id = ?"
        );
        
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }
    
    public function deleteAll($userId) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM search_history WHERE user_id = ?"
        );
        
        return $stmt->execute([$userId]);
    }
}
?>
