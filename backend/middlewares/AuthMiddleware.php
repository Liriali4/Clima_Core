<?php
// Authentication middleware

class AuthMiddleware {
    private $jwtSecret;
    
    public function __construct() {
        $this->jwtSecret = getenv('JWT_SECRET') ?: 'your_secret_key_change_this';
    }
    
    public function handle() {
        $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        
        if (!isset($headers['authorization'])) {
            Response::error('No token provided', 401);
            exit;
        }
        
        $token = preg_replace('/^Bearer\s+/i', '', $headers['authorization']);
        
        try {
            $payload = $this->verifyToken($token);
            // Store user information in session for use in controllers
            $_SESSION['user_id'] = $payload['user_id'];
            $_SESSION['user_role'] = isset($payload['role']) ? $payload['role'] : 'user';
            return $payload;
        } catch (Exception $e) {
            Response::error($e->getMessage(), 401);
            exit;
        }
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
    
    public static function getUserId() {
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }

    public static function getUserRole() {
        return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
    }
}
?>
