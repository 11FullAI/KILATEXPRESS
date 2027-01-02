
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelacakan Pengiriman - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .brand-title {
            color: #0d47a1;
            letter-spacing: 1px;
        }

        .main-card {
            border: none;
            border-radius: 16px;
        }

        .tracking-card {
            max-width: 850px;
        }

        .search-card {
            max-width: 650px;
        }

        .info-box {
            background: #f8faff;
            border-radius: 10px;
            padding: 16px;
            height: 100%;
        }

        .info-label {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
            margin-bottom: 0;
        }

        .timeline {
            position: relative;
            padding-left: 35px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 28px;
        }

        .timeline-item:not(:last-child)::before {
            content: "";
            position: absolute;
            left: -27px;
            top: 14px;
            height: calc(100% + 2px);
            border-left: 2px solid #dce4ef;
        }

        .timeline-dot {
            position: absolute;
            left: -35px;
            top: 2px;
            width: 18px;
            height: 18px;
            background: #0d6efd;
            border: 4px solid #dce9ff;
            border-radius: 50%;
        }

        .timeline-item:first-child .timeline-dot {
            background: #198754;
            border-color: #d1e7dd;
        }

        .timeline-time {
            font-size: 13px;
            color: #6c757d;
        }

        .section-title {
            font-weight: 700;
            color: #263238;
        }

        @media (max-width: 576px) {
            .container {
                padding-left: 16px;
                padding-right: 16px;
            }

            .card-body {
                padding: 20px !important;
            }
        }
    </style>
</head>

<body>

<div class="container py-5">

    <header class="text-center mb-5">
        <h1 class="fw-bold brand-title">KILATEXPRESS</h1>
        <p class="text-muted">
            Lacak pengiriman paket Anda dengan mudah, cepat, dan aman.
        </p>
    </header>

    <!-- Form Pencarian -->
    <div class="card main-card shadow-sm mx-auto mb-4 search-card">
        <div class="card-body p-4">

            <h4 class="section-title mb-3">Lacak Pengiriman</h4>

            <form action="<?= base_url('tracking') ?>" method="get">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nomor Resi
                    </label>

                    <input
                        type="text"
                        name="tracking_number"
                        class="form-control form-control-lg"
                        placeholder="Contoh: KXP20261230003"
                        value="<?= esc($trackingNumber) ?>"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    Lacak Sekarang
                </button>

            </form>
        </div>
    </div>

    <?php if ($trackingNumber !== ''): ?>

        <?php if ($shipment): ?>

            <div class="card main-card shadow-sm mx-auto tracking-card">
                <div class="card-body p-4">

                    <!-- Informasi Pengiriman -->
                    <h4 class="section-title mb-4">
                        Informasi Pengiriman
                    </h4>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <div class="info-box">
                                <p class="info-label">Nomor Resi</p>
                                <p class="info-value">
                                    <?= esc($shipment['tracking_number']) ?>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <p class="info-label">Nama Penerima</p>
                                <p class="info-value">
                                    <?php
$receiverName = $shipment['receiver_name'] ?? '';
$maskedName = '';

if (strlen($receiverName) > 0) {
    $maskedName = substr($receiverName, 0, 1) . str_repeat('*', strlen($receiverName) - 1);
}
?>

<?= esc($maskedName) ?>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <p class="info-label">Asal Pengiriman</p>
                                <p class="info-value">
                                    <?= esc($shipment['origin']) ?>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box">
                                <p class="info-label">Tujuan Pengiriman</p>
                                <p class="info-value">
                                    <?= esc($shipment['destination']) ?>
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="alert alert-primary d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <strong>Status Pengiriman</strong>

                        <span class="badge bg-primary fs-6">
                            <?= esc($shipment['status']) ?>
                        </span>
                    </div>

                    <hr class="my-4">

                    <!-- Timeline -->
                    <h5 class="section-title mb-4">
                        Riwayat Pengiriman
                    </h5>

                    <?php if (!empty($events)): ?>

                        <div class="timeline">

                            <?php foreach ($events as $event): ?>

                                <div class="timeline-item">

                                    <span class="timeline-dot"></span>

                                    <h6 class="fw-bold mb-1">
                                        <?= esc($event['status']) ?>
                                    </h6>

                                    <p class="text-muted mb-1">
                                        <?= esc($event['description']) ?>
                                    </p>

                                    <?php if (!empty($event['location'])): ?>
                                        <p class="small mb-1">
                                            Lokasi:
                                            <?= esc($event['location']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <small class="timeline-time">
                                        <?= esc($event['event_time']) ?>
                                    </small>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <p class="text-muted">
                            Belum ada riwayat pengiriman.
                        </p>

                    <?php endif; ?>

                </div>
            </div>

        <?php else: ?>

            <div class="alert alert-warning mx-auto search-card">
                <strong>Nomor resi tidak ditemukan.</strong>
                Silakan periksa kembali nomor resi Anda.
            </div>

        <?php endif; ?>

    <?php endif; ?>

    <footer class="text-center mt-5">
        <small class="text-muted">
            &copy; <?= date('Y') ?> KILATEXPRESS. All Rights Reserved.
        </small>
    </footer>

</div>

</body>
</html>
