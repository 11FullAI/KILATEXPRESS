<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">KILATEXPRESS ADMIN</span>

        <a href="<?= base_url('admin/users') ?>" class="btn btn-light btn-sm">
            Kembali
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h3>Detail Pengguna</h3>
            <p class="text-muted">
                Informasi lengkap pengguna KILATEXPRESS.
            </p>

            <hr>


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


            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID Pengguna</th>
                    <td><?= esc($user['id']) ?></td>
                </tr>

                <tr>
                    <th>Nama</th>
                    <td><?= esc($user['name']) ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?= esc($user['email']) ?></td>
                </tr>

                <tr>
                    <th>Telepon</th>
                    <td><?= esc($user['phone'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td><?= esc($user['address'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td>
                        <?php if ($user['role'] === 'admin'): ?>
                            <span class="badge bg-dark">Admin</span>
                        <?php else: ?>
                            <span class="badge bg-primary">Pelanggan</span>
                        <?php endif; ?>
                    </td>
                </tr>

                <tr>
                    <th>Tanggal Pendaftaran</th>
                    <td><?= esc($user['created_at'] ?? '-') ?></td>
                </tr>

            </table>

            <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>"
            class="btn btn-warning">
                Edit Pengguna
            </a>

            <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary">
                Kembali ke Daftar Pengguna
            </a>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
