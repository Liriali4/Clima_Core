<?php
// Response utility

class Response {
    public static function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    public static function success($data, $message = null, $status = 200) {
        $response = ['success' => true];
        
        if ($message) {
            $response['message'] = $message;
        }
        
        $response['data'] = $data;
        
        self::json($response, $status);
    }

    public static function error($message, $status = 400) {
        self::json([
            'success' => false,
            'error' => $message
        ], $status);
    }
}
?>