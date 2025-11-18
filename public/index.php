<?php
// === Autoloader ===
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../';
    $class = str_replace('\\', '/', $class);
    $file = $baseDir . $class . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// === Load config ===
$cfg = require __DIR__ . '/../config/env.php';

use Src\Helpers\Response;
use Src\Middlewares\CorsMiddleware;

// === Handle CORS ===
CorsMiddleware::handle($cfg);

// Preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// === URI dan Method ===
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$path = str_replace($scriptDir, '', $uri);
$path = '/' . trim($path, '/');

// ✅ FIX agar route tidak ketimpa /index.php
$path = str_replace('/index.php', '', $path);

$method = $_SERVER['REQUEST_METHOD'];

// === Routes ===
$routes = [
    // ✅ Root route
    ['GET', '/', 'Src\\Controllers\\HealthController@show'],
    ['GET', '/api/v1/health', 'Src\\Controllers\\HealthController@show'],
    ['POST', '/api/v1/auth/login', 'Src\\Controllers\\AuthController@login'],
    ['POST', '/api/v1/auth/register', 'Src\\Controllers\\AuthController@register'],
    ['GET', '/api/v1/users', 'Src\\Controllers\\UserController@index'],
    ['GET', '/api/v1/contract', 'Src\\Controllers\\HealthController@contract'],
    ['GET', '/api/v1/users/{id}', 'Src\\Controllers\\UserController@show'],
    ['POST', '/api/v1/users', 'Src\\Controllers\\UserController@store'],
    ['PUT', '/api/v1/users/{id}', 'Src\\Controllers\\UserController@update'],
    ['DELETE', '/api/v1/users/{id}', 'Src\\Controllers\\UserController@destroy'],

    // Upload
    ['POST', '/api/v1/upload', 'Src\\Controllers\\UploadController@store'],
];

// === Fungsi routing matcher ===
function matchRoute(array $routes, string $method, string $path): array
{
    foreach ($routes as $route) {
        [$m, $pattern, $handler] = $route;
        if ($m !== $method) continue;

        $regex = preg_replace('/\{\w+\}/', '([\w-]+)', $pattern);
        if (preg_match('#^' . $regex . '$#', $path, $matches)) {
            array_shift($matches);
            return [$handler, $matches];
        }
    }
    return [null, null];
}

// === Cocokkan route ===
[$handler, $params] = matchRoute($routes, $method, $path);

// === Jika route tidak ditemukan ===
if (!$handler) {
    Response::jsonError(404, 'Route not found: ' . $path);
}

// === Panggil handler ===
[$class, $action] = explode('@', $handler);
if (!class_exists($class)) {
    Response::jsonError(500, "Controller '$class' not found");
}
if (!method_exists($class, $action)) {
    Response::jsonError(405, "Method '$action' not allowed in $class");
}

try {
    $controller = new $class($cfg);
    call_user_func_array([$controller, $action], $params);
} catch (Throwable $e) {
    Response::jsonError(500, "Internal Server Error: " . $e->getMessage());
}
