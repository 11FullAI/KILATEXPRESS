<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">KILATEXPRESS</span>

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
                Selamat datang di dashboard customer KILATEXPRESS.
            </p>

            <hr>

            <h5>Menu Customer</h5>

            <ul>
                <li><a href="<?= base_url('tracking') ?>">Lacak Pengiriman</a></li>
                <li>Riwayat Pengiriman</li>
                <li><a href="<?= base_url('complaints/create') ?>">Buat Pengaduan</a></li>
                <li><a href="<?= base_url('complaints') ?>">Riwayat Pengaduan</a></li>
            </ul>

            <p class="text-muted mb-0">
                Fitur-fitur tersebut akan kita bangun secara bertahap.
            </p>
        </div>
    </div>
</div>

</body>
</html>