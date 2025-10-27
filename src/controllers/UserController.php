<?php
namespace Src\Controllers;

use Src\Helpers\Response;

class UserController
{
    public function index()
    {
        // Contoh data dummy (nanti bisa diganti ambil dari DB)
        $users = [
            ['id' => 1, 'name' => 'Albheryani', 'email' => 'bhert@example.com'],
            ['id' => 2, 'name' => 'Agus Katik', 'email' => 'agus@example.com']
        ];

        Response::json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function show($id)
    {
        $user = ['id' => $id, 'name' => 'User ' . $id, 'email' => 'user' . $id . '@example.com'];

        Response::json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function store()
    {
        // Simulasi input POST JSON
        $data = json_decode(file_get_contents('php://input'), true);

        Response::json([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'data' => $data
        ]);
    }

    public function update($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        Response::json([
            'success' => true,
            'message' => "User dengan ID $id berhasil diupdate",
            'data' => $data
        ]);
    }

    public function destroy($id)
    {
        Response::json([
            'success' => true,
            'message' => "User dengan ID $id berhasil dihapus"
        ]);
    }
}
