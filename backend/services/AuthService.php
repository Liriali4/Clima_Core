<?php
// Authentication service

class AuthService {
    private $userModel;
    private $jwtSecret;
    
    public function __construct($pdo) {
        $this->userModel = new User($pdo);
        $this->jwtSecret = getenv('JWT_SECRET') ?: 'your_secret_key_change_this';
    }

    public function register($userData) {
        // Validate input
        if (strlen($userData['password']) < 6) {
            throw new Exception('Password must be at least 6 characters');
        }
        
        if (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format');
        }
        
        // Check if user exists
        if ($this->userModel->findByEmail($userData['email'])) {
            throw new Exception('Email already registered');
        }
        
        if ($this->userModel->findByUsername($userData['username'])) {
            throw new Exception('Username already taken');
        }
        
        // Determine role for new user
        $userData['role'] = ($userData['email'] === '20230237@isptec.co.ao') ? 'admin' : 'user';

        // Hash password
        $userData['password_hash'] = password_hash($userData['password'], PASSWORD_DEFAULT);
        unset($userData['password']);
        
        // Create user
        $userId = $this->userModel->create($userData);
        $user = $this->userModel->findById($userId);
        
        // Generate token
        $token = $this->generateToken($user);
        
        return [
            'user' => $this->sanitizeUser($user),
            'token' => $token
        ];
    }

    public function authenticate($credentials) {
        $user = $this->userModel->findByEmail($credentials['email']);
        
        if (!$user) {
            throw new Exception('Invalid credentials');
        }
        
        if (!password_verify($credentials['password'], $user['password_hash'])) {
            throw new Exception('Invalid credentials');
        }

        $this->userModel->recordLogin($user['id']);
        $user = $this->userModel->findById($user['id']);
        
        $token = $this->generateToken($user);
        
        return [
            'user' => $this->sanitizeUser($user),
            'token' => $token
        ];
    }

    public function changePassword($userId, $currentPassword, $newPassword) {
        if (strlen($newPassword) < 6) {
            throw new Exception('Password must be at least 6 characters');
        }

        $user = $this->userModel->findById($userId);
        if (!$user) {
            throw new Exception('User not found');
        }

        if (!password_verify($currentPassword, $user['password_hash'])) {
            throw new Exception('Current password is incorrect');
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->userModel->update($userId, ['password_hash' => $passwordHash]);

        return ['message' => 'Password updated successfully'];
    }
    
    public function getUserFromToken($token) {
        $payload = $this->verifyToken($token);
        $user = $this->userModel->findById($payload['user_id']);
        
        if (!$user) {
            throw new Exception('User not found');
        }
        
        return $this->sanitizeUser($user);
    }

    public function getUserById($id) {
        return $this->userModel->findById($id);
    }
    
    public function listUsers() {
        return $this->userModel->getAll();
    }

    public function sanitizeUser($user) {
        return [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => isset($user['role']) ? $user['role'] : 'user',
            'status' => isset($user['status']) ? $user['status'] : 'active',
            'avatar_url' => isset($user['avatar_url']) ? $user['avatar_url'] : null,
            'preferred_language' => isset($user['preferred_language']) ? $user['preferred_language'] : 'pt',
            'preferred_theme' => isset($user['preferred_theme']) ? $user['preferred_theme'] : 'light',
            'last_login' => isset($user['last_login']) ? $user['last_login'] : null,
            'created_at' => isset($user['created_at']) ? $user['created_at'] : null
        ];
    }
    
    private function generateToken($user) {
        $header = base64_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = base64_encode(json_encode([
            'user_id' => $user['id'],
            'email' => $user['email'],
            'role' => isset($user['role']) ? $user['role'] : 'user',
            'exp' => time() + (60 * 60 * 24) // 24 hours
        ]));
        
        $signature = hash_hmac('sha256', "$header.$payload", $this->jwtSecret, true);
        $signature = base64_encode($signature);
        
        return "$header.$payload.$signature";
    }
    
    private function verifyToken($token) {
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            throw new Exception('Invalid token format');
        }
        
        list($header, $payload, $signature) = $parts;
        
        $validSignature = base64_encode(hash_hmac('sha256', "$header.$payload", $this->jwtSecret, true));
        
        if ($signature !== $validSignature) {
            throw new Exception('Invalid token signature');
        }
        
        $payloadData = json_decode(base64_decode($payload), true);
        
        if ($payloadData['exp'] < time()) {
            throw new Exception('Token expired');
        }
        
        return $payloadData;
    }
}
?>
