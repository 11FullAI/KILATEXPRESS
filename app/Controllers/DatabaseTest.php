<?php

namespace App\Controllers;

use Config\Database;

class DatabaseTest extends BaseController
{
    public function index()
    {
        try {
            $db = Database::connect();
            $db->initialize();

            return 'Koneksi database KILATEXPRESS berhasil!';
        } catch (\Throwable $e) {
            return 'Koneksi database gagal: ' . $e->getMessage();
        }
    }
}