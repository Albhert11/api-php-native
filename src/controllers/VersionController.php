<?php
// src/controllers/VersionController.php

// Pastikan BaseController sudah dimuat
// Misalnya: require_once __DIR__ . '/BaseController.php'; 

// Pastikan Anda menggunakan namespace yang benar jika ada
use Src\Helpers\Response;

class VersionController extends BaseController {
    
    // Konstruktor (jika BaseController memerlukannya)
    public function __construct($cfg = null) {
        parent::__construct($cfg);
    }

    public function getVersion() {
        // Data versi yang akan dikembalikan
        $data = [
            'status'  => 'success',
            'version' => '1.0.0', 
            'message' => 'API version v1'
        ];

        // Gunakan Helper Response yang ada di index.php
        Response::json($data, 200); 
    }
}