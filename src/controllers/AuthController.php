<?php

namespace Src\Controllers;

use Src\Helpers\Response;
use Src\Repositories\UserRepository;
use Src\Validation\Validator;
use PDO;

class AuthController extends BaseController
{
    public function login()
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        // --- Validasi input ---
        $v = Validator::make($input, [
            'email' => 'required|email|max:150',
            'password' => 'required|min:6|max:72'
        ]);

        if ($v->fails()) {
            return $this->error(422, 'Validation error', $v->errors());
        }

        $repo = new UserRepository($this->cfg);
        $user = $this->findByEmail($repo, $input['email']);

        if (!$user || !password_verify($input['password'], $user['password_hash'])) {
            return $this->error(401, 'Email atau password salah');
        }

        // --- Sukses login ---
        $token = base64_encode(random_bytes(32)); // contoh token sederhana

        return $this->ok([
            'message' => 'Login berhasil 🚀',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'token' => $token
        ]);
    }

    // --- Helper ---
    private function findByEmail(UserRepository $repo, string $email)
    {
        // Akses koneksi database lewat metode statis Database::conn()
        $db = new \Src\Config\Database();
        $conn = $db::conn($this->cfg);

        $stmt = $conn->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
