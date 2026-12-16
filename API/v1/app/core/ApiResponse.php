<?php
namespace App\core;

class ApiResponse {
    public static function success($code, $message, $data = null) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status'    => 'success',
            'code'      => $code,
            'message'   => $message,
            'data'      => $data,
        ]);
    }

    public static function error($code, $message) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status'    => 'error',
            'code'      => $code,
            'message'   => $message,
            'data'      => null,
        ]);
    }

    public static function noContent() {
        http_response_code(204);
    }
}