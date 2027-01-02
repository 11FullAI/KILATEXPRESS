
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - KILATEXPRESS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5" style="max-width: 850px;">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Detail Pengaduan</h3>
                <a href="<?= base_url('complaints') ?>" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Nomor Tiket</label>
                <h5><?= esc($complaint['ticket_number']) ?></h5>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Subjek</label>
                <h5><?= esc($complaint['subject']) ?></h5>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Deskripsi Pengaduan</label>
                <p><?= nl2br(esc($complaint['description'])) ?></p>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="text-muted small">Prioritas</label>
                    <p>
                        <span class="badge bg-warning text-dark">
                            <?= esc($complaint['priority']) ?>
                        </span>
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Status</label>
                    <p>
                        <span class="badge bg-primary">
                            <?= esc($complaint['status']) ?>
                        </span>
                    </p>
                </div>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Tanggal Pengaduan</label>
                <p><?= esc($complaint['created_at']) ?></p>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Lampiran Pengaduan</label>
                <?php if (!empty($attachments)): ?>
                    <div class="list-group mt-2">
                        <?php foreach ($attachments as $att): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= esc($att['original_name']) ?></strong>
                                    <br>
                                    <small class="text-muted">
                                        <?= esc(strtoupper(pathinfo($att['original_name'], PATHINFO_EXTENSION))) ?> | 
                                        <?= number_format($att['file_size'] / 1024, 1) ?> KB
                                    </small>
                                </div>
                                <div>
                                    <?php if (in_array($att['mime_type'], ['image/jpeg', 'image/png'], true)): ?>
                                        <a href="<?= base_url('complaints/attachment/view/' . $att['id']) ?>" target="_blank" class="btn btn-sm btn-outline-primary me-2">Lihat</a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('complaints/attachment/download/' . $att['id']) ?>" class="btn btn-sm btn-secondary">Unduh</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Pengaduan tidak memiliki lampiran.</p>
                <?php endif; ?>
            </div>

            <hr>

            <?php if ($complaint['status'] === 'Selesai'): ?>
                <div class="alert alert-success">
                    <strong>Pengaduan selesai.</strong>
                    Pengaduan Anda telah selesai ditangani oleh admin.
                </div>

            <?php elseif ($complaint['status'] === 'Ditolak'): ?>
                <div class="alert alert-danger">
                    <strong>Pengaduan ditolak.</strong>
                    Pengaduan Anda tidak dapat diproses lebih lanjut.
                </div>

            <?php elseif ($complaint['status'] === 'Menunggu Pelanggan'): ?>
                <div class="alert alert-warning">
                    Admin membutuhkan informasi tambahan dari Anda.
                </div>

            <?php elseif ($complaint['status'] === 'Diproses'): ?>
                <div class="alert alert-info">
                    Pengaduan Anda sedang diproses oleh admin.
                </div>

            <?php else: ?>
                <div class="alert alert-secondary">
                    Pengaduan Anda sedang menunggu tanggapan admin.
                </div>
            <?php endif; ?>

        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Percakapan</h5>
        </div>

        <div class="card-body">
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $message): ?>
                    <?php
                        $isCustomer = $message['sender_id'] == $complaint['customer_id'];
                    ?>

                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>
                                <?= $isCustomer ? 'Pelanggan' : 'Admin' ?>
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

    <?php if (!in_array($complaint['status'], ['Selesai', 'Ditolak'], true)): ?>
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Kirim Pesan</h5>
            </div>

            <div class="card-body">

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

                <form action="<?= base_url('complaints/message/' . $complaint['id']) ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="message" class="form-label">Pesan Anda</label>
                        <textarea
                            name="message"
                            id="message"
                            class="form-control"
                            rows="4"
                            placeholder="Tulis pesan Anda di sini..."
                            required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
