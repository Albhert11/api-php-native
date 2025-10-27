<?php
namespace Src\Middlewares;

/**
 * CorsMiddleware
 * Bertanggung jawab untuk menangani header Cross-Origin Resource Sharing (CORS).
 */
if (!class_exists('Src\\Middlewares\\CorsMiddleware')) {
    class CorsMiddleware
    {
        /**
         * Menangani dan menetapkan header CORS.
         *
         * @param array $cfg Array konfigurasi, digunakan untuk membaca allowed_origins.
         * @return void
         */
        public static function handle(array $cfg): void
        {
            // 1. Tentukan Origin yang Diizinkan
            $allowedOrigins = $cfg['app']['allowed_origins'] ?? [];
            $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

            // Jika origin diizinkan atau daftar kosong → izinkan
            if (in_array($origin, $allowedOrigins) || empty($allowedOrigins)) {
                header("Access-Control-Allow-Origin: " . $origin);
            } else {
                // Jika tidak diizinkan, gunakan '*' (tidak direkomendasikan untuk produksi)
                header("Access-Control-Allow-Origin: *");
            }

            // 2. Set Header Lainnya
            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 3600'); // Cache preflight selama 1 jam
        }
    }
}
