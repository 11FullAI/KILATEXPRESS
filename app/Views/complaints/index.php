
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Saya - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Pengaduan Saya</h2>
            <p class="text-muted">Daftar pengaduan pengiriman Anda.</p>
        </div>

        <div>
            <a href="<?= base_url('complaints/create') ?>" class="btn btn-primary">
                Buat Pengaduan
            </a>

            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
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

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <?php if (!empty($complaints)): ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No. Tiket</th>
                                <th>Subjek</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($complaints as $complaint): ?>
                                <tr>
                                    <td>
                                        <?= esc($complaint['ticket_number']) ?>
                                    </td>

                                    <td>
                                        <?= esc($complaint['subject']) ?>
                                    </td>

                                    <td>
                                        <?= esc($complaint['priority']) ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">
                                            <?= esc($complaint['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= esc($complaint['created_at']) ?>
                                    </td>

                                    <td>
                                        <a href="<?= base_url('complaints/detail/' . $complaint['id']) ?>"
                                           class="btn btn-info btn-sm text-white">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php else: ?>

                <div class="text-center py-5">
                    <h5>Belum Ada Pengaduan</h5>
                    <p class="text-muted mb-0">
                        Anda belum pernah membuat pengaduan.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
