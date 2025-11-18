<?php 
namespace Src\Controllers;

use Src\Helpers\Response;
use PDO;
use PDOException;

class UserController 
{
    private $db;

    public function __construct()
    {
        $host = 'localhost';
        $dbname = 'apiphp';
        $username = 'root'; 
        $password = '';     

        try {
            $this->db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            Response::json([
                'success' => false,
                'message' => 'Koneksi database gagal: ' . $e->getMessage()
            ]);
            exit;
        }
    }

    // GET /users
    public function index()
    {
        $stmt = $this->db->prepare("SELECT * FROM users");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        Response::json([
            'success' => true,
            'data' => $users
        ]);
    }

    // GET /users/{id}
    public function show($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            Response::json(['success' => true, 'data' => $user]);
        } else {
            Response::json(['success' => false, 'message' => 'User tidak ditemukan']);
        }
    }

    // POST /users
    public function store()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $role = $data['role'] ?? 'user';

        if (!$name || !$email || !$password) {
            Response::json(['success' => false, 'message' => 'Name, email, dan password wajib diisi']);
            return;
        }

        // Hash password pakai SHA-256
        $password_hash = hash('sha256', $password);

        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, password_hash, role, created_at, updated_at)
            VALUES (?, ?, ?, ?, NOW(), NOW())
        ");
        $stmt->execute([$name, $email, $password_hash, $role]);

        Response::json([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'data' => [
                'id' => $this->db->lastInsertId(),
                'name' => $name,
                'email' => $email,
                'role' => $role
            ]
        ]);
    }

    // PUT /users/{id}
    public function update($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $role = $data['role'] ?? 'user';

        // Update password hanya jika dikirim
        if ($password) {
            $password_hash = hash('sha256', $password);
            $stmt = $this->db->prepare("
                UPDATE users SET name = ?, email = ?, password_hash = ?, role = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$name, $email, $password_hash, $role, $id]);
        } else {
            $stmt = $this->db->prepare("
                UPDATE users SET name = ?, email = ?, role = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$name, $email, $role, $id]);
        }

        Response::json([
            'success' => true,
            'message' => "User dengan ID $id berhasil diupdate",
            'data' => [
                'id' => $id,
                'name' => $name,
                'email' => $email,
                'role' => $role
            ]
        ]);
    }

    // DELETE /users/{id}
    public function destroy($id)
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        Response::json([
            'success' => true,
            'message' => "User dengan ID $id berhasil dihapus"
        ]);
    }
}
