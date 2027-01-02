
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengiriman - KILATEXPRESS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h3>Edit Pengiriman</h3>
            <p class="text-muted">Perbarui informasi pengiriman pelanggan.</p>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <div><?= esc($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/shipments/update/' . $shipment['id']) ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label">Pelanggan</label>
                            <select name="customer_id" class="form-select" required>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?= esc($customer['id']) ?>"
                                        <?= $customer['id'] == $shipment['customer_id'] ? 'selected' : '' ?>>
                                        <?= esc($customer['name']) ?> - <?= esc($customer['email']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Resi</label>
                            <input type="text" name="tracking_number" class="form-control"
                                   value="<?= esc($shipment['tracking_number']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Pengirim</label>
                                <input type="text" name="sender_name" class="form-control"
                                       value="<?= esc($shipment['sender_name']) ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Penerima</label>
                                <input type="text" name="receiver_name" class="form-control"
                                       value="<?= esc($shipment['receiver_name']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota Asal</label>
                                <input type="text" name="origin" class="form-control"
                                       value="<?= esc($shipment['origin']) ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota Tujuan</label>
                                <input type="text" name="destination" class="form-control"
                                       value="<?= esc($shipment['destination']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Paket</label>
                            <textarea name="package_description" class="form-control" rows="3"><?= esc($shipment['package_description'] ?? '') ?></textarea>
                        </div>
<div class="mb-3">
    <label class="form-label">Status Pengiriman</label>
    <select name="status" class="form-select" required>
        <?php
        $statuses = [
            'Menunggu',
            'Diproses',
            'Dalam Perjalanan',
            'Tiba di Tujuan',
            'Diterima',
            'Dibatalkan'
        ];

        foreach ($statuses as $status):
        ?>
            <option value="<?= esc($status) ?>"
                <?= $shipment['status'] === $status ? 'selected' : '' ?>>
                <?= esc($status) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

                        <div class="mb-3">
                            <label class="form-label">Estimasi Tiba</label>
                            <input type="date" name="estimated_delivery" class="form-control"
                                   value="<?= esc($shipment['estimated_delivery'] ?? '') ?>">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/shipments') ?>" class="btn btn-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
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
