
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan Admin - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5" style="max-width: 900px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Detail Pengaduan</h2>
            <p class="text-muted mb-0">Informasi dan pengelolaan pengaduan pelanggan.</p>
        </div>

        <a href="<?= base_url('admin/complaints') ?>"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- INFORMASI PENGADUAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <p class="text-muted mb-1">Nomor Tiket</p>
            <h5><?= esc($complaint['ticket_number']) ?></h5>

            <hr>

            <p class="text-muted mb-1">Subjek</p>
            <h5><?= esc($complaint['subject']) ?></h5>

            <hr>

            <p class="text-muted mb-1">Deskripsi Pengaduan</p>
            <p><?= nl2br(esc($complaint['description'])) ?></p>

            <hr>

            <p class="text-muted mb-1">Prioritas</p>
            <strong><?= esc($complaint['priority']) ?></strong>

            <hr>

            <p class="text-muted mb-1">Status</p>
            <span class="badge bg-primary">
                <?= esc($complaint['status']) ?>
            </span>

            <hr>

            <p class="text-muted mb-1">Tanggal Pengaduan</p>
            <p class="mb-0"><?= esc($complaint['created_at']) ?></p>

        </div>
    </div>

    <!-- RIWAYAT PERCAKAPAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Percakapan</h5>
        </div>

        <div class="card-body">

            <?php if (!empty($messages)): ?>

                <?php foreach ($messages as $message): ?>

                    <div class="border rounded p-3 mb-3">

                        <div class="d-flex justify-content-between mb-2">
                            <strong>
                                <?= $message['sender_id'] == $complaint['customer_id']
                                    ? 'Pelanggan'
                                    : 'Admin' ?>
                            </strong>

                            <small class="text-muted">
                                <?= esc($message['created_at']) ?>
                            </small>
                        </div>

                        <p class="mb-0">
                            <?= nl2br(esc($message['message'])) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="text-muted mb-0">Belum ada percakapan.</p>

            <?php endif; ?>

        </div>
    </div>

    <!-- FORM BALASAN ADMIN -->
    <?php if (!in_array($complaint['status'], ['Selesai', 'Ditolak'], true)): ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Balas Pengaduan</h5>
            </div>

            <div class="card-body">

                <form action="<?= base_url('admin/complaints/reply/' . $complaint['id']) ?>"
                      method="post">

                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="message" class="form-label">
                            Pesan Balasan
                        </label>

                        <textarea
                            name="message"
                            id="message"
                            class="form-control"
                            rows="4"
                            placeholder="Tulis balasan untuk pelanggan..."
                            required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Kirim Balasan
                    </button>

                </form>

            </div>
        </div>

    <?php endif; ?>

    <!-- FORM UBAH STATUS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Ubah Status Pengaduan</h5>
        </div>

        <div class="card-body">

            <?php if (in_array($complaint['status'], ['Selesai', 'Ditolak'], true)): ?>

                <div class="alert alert-secondary mb-0">
                    Pengaduan sudah ditutup. Status tidak dapat diubah kembali.
                </div>

            <?php else: ?>

                <form action="<?= base_url('admin/complaints/status/' . $complaint['id']) ?>"
                      method="post">

                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="status" class="form-label">
                            Pilih Status
                        </label>

                        <select name="status" id="status" class="form-select" required>

                            <?php
                            $allowedStatuses = [
                                'Menunggu',
                                'Diproses',
                                'Menunggu Pelanggan',
                                'Selesai',
                                'Ditolak'
                            ];
                            ?>

                            <?php foreach ($allowedStatuses as $status): ?>
                                <option value="<?= esc($status) ?>"
                                    <?= $complaint['status'] === $status ? 'selected' : '' ?>>
                                    <?= esc($status) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Simpan Perubahan Status
                    </button>

                </form>

            <?php endif; ?>

        </div>
    </div>

    <!-- RIWAYAT PERUBAHAN STATUS -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Perubahan Status</h5>
        </div>

        <div class="card-body">

            <?php if (!empty($statusHistories)): ?>

                <?php foreach ($statusHistories as $history): ?>

                    <div class="border rounded p-3 mb-3">

                        <strong>
                            <?= $history['old_status']
                                ? esc($history['old_status'])
                                : 'Pengaduan Dibuat' ?>
                            →
                            <?= esc($history['new_status']) ?>
                        </strong>

                        <p class="text-muted mb-1">
                            <?= esc($history['note'] ?? '-') ?>
                        </p>

                        <small class="text-muted">
                            <?= esc($history['created_at']) ?>
                        </small>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="text-muted mb-0">
                    Belum ada riwayat perubahan status.
                </p>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
