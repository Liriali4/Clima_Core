<?php
// Authentication controller

class AuthController {
    private $authService;
    
    public function __construct($pdo) {
        $this->authService = new AuthService($pdo);
    }

    public function register() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!$data || !isset($data['username']) || !isset($data['email']) || !isset($data['password'])) {
                Response::error('Missing required fields', 400);
                return;
            }
            
            $result = $this->authService->register($data);
            Response::success($result, 'User registered successfully', 201);
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 400);
        }
    }

    public function login() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!$data || !isset($data['email']) || !isset($data['password'])) {
                Response::error('Missing email or password', 400);
                return;
            }
            
            $result = $this->authService->authenticate($data);
            Response::success($result, 'Login successful');
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 401);
        }
    }

    public function profile() {
        try {
            $headers = getallheaders();
            $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
            
            if (!$token) {
                Response::error('No token provided', 401);
                return;
            }
            
            $user = $this->authService->getUserFromToken($token);
            Response::success($user);
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 401);
        }
    }

    public function changePassword() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data || !isset($data['currentPassword']) || !isset($data['newPassword'])) {
                Response::error('Missing current password or new password', 400);
                return;
            }

            $userId = AuthMiddleware::getUserId();
            if (!$userId) {
                Response::error('Unauthorized', 401);
                return;
            }

            $result = $this->authService->changePassword($userId, $data['currentPassword'], $data['newPassword']);
            Response::success($result, 'Password updated successfully');
        } catch (Exception $e) {
            Response::error($e->getMessage(), 400);
        }
    }

    public function users() {
        $role = AuthMiddleware::getUserRole();
        if ($role !== 'admin') {
            Response::error('Access denied', 403);
            return;
        }

        $users = $this->authService->listUsers();
        Response::success(['users' => $users]);
    }
}
?>