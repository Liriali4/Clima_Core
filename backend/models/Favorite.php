<?php
// Favorite model

class Favorite {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM favorites WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($userId, $location) {
        // Check if already exists
        $stmt = $this->pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND LOWER(location) = LOWER(?)");
        $stmt->execute([$userId, $location]);
        
        if ($stmt->fetch()) {
            throw new Exception('Location already in favorites');
        }
        
        $stmt = $this->pdo->prepare(
            "INSERT INTO favorites (user_id, location) VALUES (?, ?)"
        );
        
        $stmt->execute([$userId, $location]);
        
        return [
            'id' => $this->pdo->lastInsertId(),
            'user_id' => $userId,
            'location' => $location,
            'created_at' => date('Y-m-d H:i:s')
        ];
    }
    
    public function delete($id, $userId) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM favorites WHERE id = ? AND user_id = ?"
        );
        
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }
    
    public function exists($userId, $location) {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM favorites WHERE user_id = ? AND location = ?"
        );
        $stmt->execute([$userId, $location]);
        return $stmt->fetch() !== false;
    }
}
?>
