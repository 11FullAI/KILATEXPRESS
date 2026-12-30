<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">KILATEXPRESS ADMIN</span>

        <form action="<?= base_url('logout') ?>" method="post">
    <?= csrf_field() ?>

    <button type="submit" class="btn btn-light btn-sm">
        Logout
    </button>
</form>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3>Selamat Datang, <?= esc(session()->get('name')) ?>!</h3>

            <p class="text-muted">
                Selamat datang di dashboard administrator KILATEXPRESS.
            </p>

            <hr>

            <h5>Menu Administrator</h5>

            <ul>
                <li>Kelola Pengguna</li>
                <li>Kelola Pengiriman</li>
                <li>Kelola Pengaduan</li>
                <li>Laporan</li>
            </ul>

            <p class="text-muted mb-0">
                Fitur administrator akan dibangun secara bertahap.
            </p>
        </div>
    </div>
</div>

</body>
</html>