<?php
// Authentication controller

class AuthController {
    private $authService;
    private $userModel;
    
    public function __construct($pdo) {
        $this->authService = new AuthService($pdo);
        $this->userModel = new User($pdo);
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
            $headers = array_change_key_case(getallheaders(), CASE_LOWER);
            $token = isset($headers['authorization']) ? preg_replace('/^Bearer\s+/i', '', $headers['authorization']) : null;
            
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

    public function updateProfile() {
        try {
            $userId = AuthMiddleware::getUserId();
            if (!$userId) {
                Response::error('Unauthorized', 401);
                return;
            }

            $data = json_decode(file_get_contents('php://input'), true);
            if (!$data) {
                Response::error('No profile data provided', 400);
                return;
            }

            $updates = [];

            if (isset($data['preferred_language'])) {
                $language = trim($data['preferred_language']);
                if (!in_array($language, ['pt', 'en'])) {
                    Response::error('Invalid language', 400);
                    return;
                }
                $updates['preferred_language'] = $language;
            }

            if (isset($data['preferred_theme'])) {
                $theme = trim($data['preferred_theme']);
                if (!in_array($theme, ['light', 'dark'])) {
                    Response::error('Invalid theme', 400);
                    return;
                }
                $updates['preferred_theme'] = $theme;
            }

            if (isset($data['avatar_url'])) {
                $updates['avatar_url'] = trim($data['avatar_url']) ?: null;
            }

            if (!$updates) {
                Response::error('No supported profile fields provided', 400);
                return;
            }

            $updated = $this->userModel->update($userId, $updates);
            if (!$updated) {
                Response::error('Unable to update profile', 500);
                return;
            }

            $user = $this->userModel->findById($userId);
            Response::success($this->authService->sanitizeUser($user), 'Profile updated successfully');

        } catch (Exception $e) {
            Response::error($e->getMessage(), 400);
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

    public function updateUserRole($id) {
        $role = AuthMiddleware::getUserRole();
        $currentUserId = AuthMiddleware::getUserId();

        if ($role !== 'admin') {
            Response::error('Access denied', 403);
            return;
        }

        if (!$id || !is_numeric($id)) {
            Response::error('Invalid user ID', 400);
            return;
        }

        if ($currentUserId == $id) {
            Response::error('Cannot change your own role', 403);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $newRole = isset($data['role']) ? trim($data['role']) : null;

        if (!in_array($newRole, ['user', 'admin'])) {
            Response::error('Invalid role specified', 400);
            return;
        }

        $targetUser = $this->userModel->findById($id);
        if (!$targetUser) {
            Response::error('User not found', 404);
            return;
        }

        $updated = $this->userModel->setRole($id, $newRole);
        if (!$updated) {
            Response::error('Unable to update user role', 500);
            return;
        }

        Response::success([
            'id' => $id,
            'role' => $newRole
        ], 'User role updated successfully');
    }

    public function deleteUser($id) {
        $role = AuthMiddleware::getUserRole();
        $currentUserId = AuthMiddleware::getUserId();

        if ($role !== 'admin') {
            Response::error('Access denied', 403);
            return;
        }

        if (!$id || !is_numeric($id)) {
            Response::error('Invalid user ID', 400);
            return;
        }

        if ($currentUserId == $id) {
            Response::error('Cannot delete your own account', 403);
            return;
        }

        $targetUser = $this->userModel->findById($id);
        if (!$targetUser) {
            Response::error('User not found', 404);
            return;
        }

        $deleted = $this->userModel->delete($id);
        if (!$deleted) {
            Response::error('Unable to delete user', 500);
            return;
        }

        Response::success(['id' => $id], 'User deleted successfully');
    }
}
?>
