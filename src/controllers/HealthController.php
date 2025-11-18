<?php
namespace Src\Controllers;

use Src\Helpers\Response;

class HealthController
{
    public function welcome()
    {
        Response::json([
            'success' => true,
            'message' => 'Welcome to API-PHP-NATIVE 🚀',
            'version' => 'v1.0.0',
            'server_time' => date('Y-m-d H:i:s'),
            'available_routes' => [
                'GET /api/v1/health' => 'Health check endpoint',
                'POST /api/v1/auth/login' => 'User login endpoint',
                'GET /api/v1/users' => 'List all users',
                'GET /api/v1/contract' => 'API documentation',
            ]
        ]);
    }

    public function show()
    {
        Response::json([
            'success' => true,
            'status' => 'ok',
            'message' => 'API is running smoothly 🚀',
            'server_time' => date('Y-m-d H:i:s')
        ]);
    }

    public function contract()
    {
        include __DIR__ . '/../../public/api-contract.php';
    }
}
