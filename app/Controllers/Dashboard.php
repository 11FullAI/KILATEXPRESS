<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // Cek apakah pengguna sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Pastikan hanya customer yang masuk
        if (session()->get('role') !== 'customer') {
            return redirect()->to('/login');
        }

        return view('dashboard/index');
    }
}