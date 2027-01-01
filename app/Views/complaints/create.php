
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5" style="max-width: 750px;">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-2">Buat Pengaduan</h3>

            <p class="text-muted mb-4">
                Sampaikan kendala pengiriman Anda kepada tim KILATEXPRESS.
            </p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form
                action="<?= base_url('complaints/store') ?>"
                method="post"
                enctype="multipart/form-data"
            >

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nomor Resi (Opsional)
                    </label>

                    <input
                        type="text"
                        name="tracking_number"
                        class="form-control"
                        placeholder="Contoh: KXP20261230003"
                        value="<?= esc(old('tracking_number')) ?>"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Subjek Pengaduan
                    </label>

                    <input
                        type="text"
                        name="subject"
                        class="form-control"
                        maxlength="150"
                        value="<?= esc(old('subject')) ?>"
                        placeholder="Contoh: Paket belum diterima"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi Pengaduan
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="5"
                        placeholder="Jelaskan masalah yang Anda alami..."
                        required
                    ><?= esc(old('description')) ?></textarea>
                </div>

                <!-- Lampiran Pengaduan -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Lampiran (Opsional)
                    </label>

                    <input
                        type="file"
                        name="attachments[]"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.pdf"
                        multiple
                    >

                    <small class="text-muted">
                        Maksimal 3 file. Format JPG, JPEG, PNG, atau PDF.
                        Ukuran maksimal 2MB per file.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <a href="<?= base_url('complaints') ?>"
                       class="btn btn-outline-secondary w-50">
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-primary w-50">
                        Kirim Pengaduan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
