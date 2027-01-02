<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

        <span class="navbar-brand">KILATEXPRESS ADMIN</span>

        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-light btn-sm">
            Kembali
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h3>Kelola Pengguna</h3>

            <p class="text-muted">
                Daftar seluruh pengguna KILATEXPRESS.
            </p>

            <hr>

            <!-- Statistik Pengguna -->
            <div class="row mb-4">

                <div class="col-md-4 mb-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Pengguna</h6>
                            <h2><?= esc($totalUsers) ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Total Pelanggan</h6>
                            <h2><?= esc($totalCustomers) ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card bg-dark text-white">
                        <div class="card-body">
                            <h6>Total Admin</h6>
                            <h2><?= esc($totalAdmins) ?></h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Form Pencarian -->
            <form action="<?= base_url('admin/users') ?>" method="get" class="row g-2 mb-3">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari nama atau email pengguna..."
                        value="<?= esc($keyword ?? '') ?>"
                    >
                </div>

                <div class="col-md-4">
                    <select name="role" class="form-select">
                        <option value="">Semua Pengguna</option>

                        <option value="customer" <?= ($role ?? '') === 'customer' ? 'selected' : '' ?>>
                            Pelanggan
                        </option>

                        <option value="admin" <?= ($role ?? '') === 'admin' ? 'selected' : '' ?>>
                            Admin
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Cari
                    </button>
                </div>

            </form>

            <!-- Tabel Pengguna -->
            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    
<tbody>
    <?php if (!empty($users)): ?>

        <?php $no = 1; ?>

        <?php foreach ($users as $user): ?>

            <tr>
                <td><?= $no++ ?></td>

                <td><?= esc($user['name']) ?></td>

                <td><?= esc($user['email']) ?></td>

                <td><?= esc($user['phone'] ?? '-') ?></td>

                <td>
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge bg-dark">Admin</span>
                    <?php else: ?>
                        <span class="badge bg-success">Pelanggan</span>
                    <?php endif; ?>
                </td>

                <td>
                    
<a href="<?= base_url('admin/users/detail/' . $user['id']) ?>"
   class="btn btn-info btn-sm text-white">
    Detail
</a>

<?php if ((int) session()->get('user_id') !== (int) $user['id']): ?>
    <form action="<?= base_url('admin/users/delete/' . $user['id']) ?>"
          method="post"
          class="d-inline"
          onsubmit="return confirm('Apakah kamu yakin ingin menghapus pengguna ini?')">

        <?= csrf_field() ?>

        <button type="submit" class="btn btn-danger btn-sm">
            Hapus
        </button>
    </form>
<?php endif; ?>

                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="6" class="text-center">
                Pengguna tidak ditemukan.
            </td>
        </tr>

    <?php endif; ?>
</tbody>

                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>
