<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    // Menampilkan daftar pengguna
    public function index()
    {
        $keyword = trim($this->request->getGet('keyword') ?? '');
        $role = $this->request->getGet('role') ?? '';

        $userModel = new UserModel();

        // Statistik pengguna
        $data['totalUsers'] = $userModel->countAll();

        $data['totalCustomers'] = (new UserModel())
            ->where('role', 'customer')
            ->countAllResults();

        $data['totalAdmins'] = (new UserModel())
            ->where('role', 'admin')
            ->countAllResults();

        // Pencarian pengguna
        $userQuery = new UserModel();

        if ($keyword !== '') {
            $userQuery
                ->groupStart()
                    ->like('name', $keyword)
                    ->orLike('email', $keyword)
                ->groupEnd();
        }

        // Filter berdasarkan role
        if (in_array($role, ['customer', 'admin'], true)) {
            $userQuery->where('role', $role);
        }

        $data['users'] = $userQuery
            ->orderBy('id', 'DESC')
            ->findAll();

        $data['keyword'] = $keyword;
        $data['role'] = $role;

        return view('admin/users/index', $data);
    }

    // Menampilkan detail pengguna
    public function detail($id)
{
    $userModel = new UserModel();

    $user = $userModel->find($id);

    if (!$user) {
        return redirect()->to('/admin/users')
            ->with('error', 'Pengguna tidak ditemukan.');
    }

    return view('admin/users/detail', [
        'user' => $user
    ]);
}

    // Menampilkan halaman edit pengguna
    public function edit($id)
    {
        $userModel = new UserModel();

        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/admin/users')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('admin/users/edit', [
            'user' => $user
        ]);
    }

    // Memproses perubahan data pengguna
    public function update($id)
    {
        $userModel = new UserModel();

        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/admin/users')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'phone' => 'permit_empty|max_length[20]',
            'address' => 'permit_empty|max_length[255]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address')
        ];

        $userModel->setValidationRule('email', 'required|valid_email|is_unique[users.email,id,' . $id . ']');

        $updated = $userModel->update($id, $data);

        if (!$updated) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data pengguna.');
        }

        return redirect()->to('/admin/users/detail/' . $id)
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function delete($id)
    {
        $userModel = new UserModel();

        // Memeriksa apakah pengguna tersedia
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/admin/users')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

// Mencegah penghapusan pelanggan yang masih memiliki pengiriman
if ($user['role'] === 'customer') {
    $totalPengiriman = \Config\Database::connect()
        ->table('shipments')
        ->where('customer_id', $id)
        ->countAllResults();

    if ($totalPengiriman > 0) {
        return redirect()->to('/admin/users')
            ->with(
                'error',
                'Akun tidak dapat dihapus karena masih memiliki data pengiriman.'
            );
    }
}

        // Mencegah admin menghapus akunnya sendiri
        if ((int) session()->get('user_id') === (int) $id) {
            return redirect()->to('/admin/users')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Mencegah penghapusan admin terakhir
        if ($user['role'] === 'admin') {
            $totalAdmin = (new UserModel())
                ->where('role', 'admin')
                ->countAllResults();

            if ($totalAdmin <= 1) {
                return redirect()->to('/admin/users')
                    ->with('error', 'Admin terakhir tidak dapat dihapus.');
            }
        }

        // Menghapus pengguna
        try {
            $deleted = $userModel->delete($id);

            if (!$deleted) {
                return redirect()->to('/admin/users')
                    ->with('error', 'Gagal menghapus pengguna.');
            }

        } catch (\Throwable $e) {
            log_message(
                'error',
                'Gagal menghapus pengguna ID ' . $id . ': ' . $e->getMessage()
            );

            return redirect()->to('/admin/users')
                ->with('error', 'Pengguna tidak dapat dihapus karena terdapat kendala database.');
        }

        return redirect()->to('/admin/users')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
