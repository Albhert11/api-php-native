<?php
namespace Src\Helpers;

class Response
{
    public static function json($data = [], int $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    public static function jsonError(int $statusCode, string $message)
    {
        self::json([
            'success' => false,
            'error' => [
                'code' => $statusCode,
                'message' => $message
            ]
        ], $statusCode);
    }
}
