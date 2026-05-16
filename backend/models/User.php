<?php
// User model

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $this->ensureProfileColumns();

        $stmt = $this->pdo->prepare(
            "INSERT INTO users (username, email, password_hash, role, status, preferred_language, preferred_theme) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        
        $role = isset($data['role']) ? $data['role'] : 'user';
        $stmt->execute([
            $data['username'],
            $data['email'],
            $data['password_hash'],
            $role,
            'active',
            isset($data['preferred_language']) ? $data['preferred_language'] : 'pt',
            isset($data['preferred_theme']) ? $data['preferred_theme'] : 'light'
        ]);
        
        return $this->pdo->lastInsertId();
    }
    
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['username', 'email', 'password_hash', 'preferred_language', 'preferred_theme', 'avatar_url', 'status'])) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute($values);
    }
    
    public function recordLogin($id) {
        $this->ensureProfileColumns();
        $stmt = $this->pdo->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function setRole($id, $role) {
        $validRoles = ['user', 'admin'];
        if (!in_array($role, $validRoles)) {
            return false;
        }

        $stmt = $this->pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        return $stmt->execute([$role, $id]);
    }
    
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAll() {
        $this->ensureProfileColumns();
        $stmt = $this->pdo->query("SELECT id, username, email, role, status, avatar_url, last_login, created_at, updated_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function ensureProfileColumns() {
        $columns = [
            'status' => "ALTER TABLE users ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'active'",
            'avatar_url' => "ALTER TABLE users ADD COLUMN avatar_url VARCHAR(255) NULL",
            'preferred_language' => "ALTER TABLE users ADD COLUMN preferred_language VARCHAR(5) NOT NULL DEFAULT 'pt'",
            'preferred_theme' => "ALTER TABLE users ADD COLUMN preferred_theme VARCHAR(10) NOT NULL DEFAULT 'light'",
            'last_login' => "ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL"
        ];

        foreach ($columns as $column => $sql) {
            $stmt = $this->pdo->prepare("SHOW COLUMNS FROM users LIKE ?");
            $stmt->execute([$column]);
            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->pdo->exec($sql);
            }
        }
    }
}
?>
