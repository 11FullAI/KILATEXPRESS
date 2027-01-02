<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengiriman - KILATEXPRESS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Data Pengiriman</h3>
        <p class="text-muted">Daftar seluruh pengiriman KILATEXPRESS</p>
    </div>

    <div>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">
            Kembali
        </a>

        <a href="<?= base_url('admin/shipments/create') ?>" class="btn btn-primary">
            + Tambah Pengiriman
        </a>
    </div>
</div>
            <h3>Data Pengiriman</h3>
            <p class="text-muted">Daftar seluruh pengiriman KILATEXPRESS</p>
        </div>

       <div>
   <div>
    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">
        Kembali
    </a>

    <a href="<?= base_url('admin/shipments/create') ?>" class="btn btn-primary">
        + Tambah Pengiriman
    </a>
</div>
    </a>

    <a href="<?= base_url('admin/shipments/create') ?>" class="btn btn-primary">
        + Tambah Pengiriman
    </a>
</div>
    </div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No. Resi</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Asal</th>
                            <th>Tujuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($shipments)): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($shipments as $shipment): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($shipment['tracking_number']) ?></td>
                                    <td><?= esc($shipment['sender_name']) ?></td>
                                    <td><?= esc($shipment['receiver_name']) ?></td>
                                    <td><?= esc($shipment['origin']) ?></td>
                                    <td><?= esc($shipment['destination']) ?></td>
                                    <td><?= esc($shipment['status']) ?></td>
                                    <td>
    <a href="<?= base_url('admin/shipments/edit/' . $shipment['id']) ?>"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <?php if (!in_array($shipment['status'], ['Diterima', 'Dibatalkan'])): ?>
        <form action="<?= base_url('admin/shipments/cancel/' . $shipment['id']) ?>"
              method="post"
              class="d-inline"
              onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pengiriman ini?')">

            <?= csrf_field() ?>

            <button type="submit" class="btn btn-danger btn-sm">
                Batalkan
            </button>
        </form>
    <?php endif; ?>
</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    Belum ada data pengiriman.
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