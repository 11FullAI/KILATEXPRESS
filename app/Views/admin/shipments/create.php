
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengiriman - KILATEXPRESS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <h3>Tambah Pengiriman</h3>
                <p class="text-muted">
                    Masukkan informasi pengiriman pelanggan.
                </p>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

                    <form action="<?= base_url('admin/shipments/store') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label">Pelanggan</label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">-- Pilih Pelanggan --</option>

                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?= esc($customer['id']) ?>">
                                        <?= esc($customer['name']) ?> -
                                        <?= esc($customer['email']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Resi</label>
                            <input type="text" name="tracking_number"
                                   class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Pengirim</label>
                                <input type="text" name="sender_name"
                                       class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Penerima</label>
                                <input type="text" name="receiver_name"
                                       class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota Asal</label>
                                <input type="text" name="origin"
                                       class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota Tujuan</label>
                                <input type="text" name="destination"
                                       class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Paket</label>
                            <textarea name="package_description"
                                      class="form-control" rows="3"></textarea>
                        </div>

                        
<div class="mb-3">
    <label class="form-label">Status Pengiriman</label>
    <select name="status" class="form-select" required>
        <option value="Menunggu" selected>Menunggu</option>
        <option value="Diproses">Diproses</option>
        <option value="Dalam Perjalanan">Dalam Perjalanan</option>
        <option value="Tiba di Tujuan">Tiba di Tujuan</option>
        <option value="Diterima">Diterima</option>
        <option value="Dibatalkan">Dibatalkan</option>
    </select>
</div>

                        <div class="mb-3">
                            <label class="form-label">Estimasi Tiba</label>
                            <input type="date" name="estimated_delivery"
                                   class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/shipments') ?>"
                               class="btn btn-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Pengiriman
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
