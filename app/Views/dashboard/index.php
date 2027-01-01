<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #102A43;
            --orange: #FF8C32;
            --background: #F4F7FB;
        }

        body {
            background: var(--background);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: var(--navy);
            color: white;
            min-height: 100vh;
            padding: 25px 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 45px;
        }

        .brand span {
            color: var(--orange);
        }

        .menu-title {
            color: #9FB3C8;
            font-size: 12px;
            margin: 25px 12px 12px;
            text-transform: uppercase;
        }

        .sidebar .nav-link {
            color: #D5E1EF;
            padding: 12px 14px;
            margin-bottom: 8px;
            border-radius: 9px;
            text-decoration: none;
        }

        .sidebar .nav-link i {
            margin-right: 12px;
        }

        .sidebar .nav-link.active {
            background: var(--orange);
            color: white;
        }

        .sidebar .nav-link:hover:not(.active) {
            background: #1D4E89;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: var(--navy);
            font-weight: 800;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #FFF0E4;
            color: var(--orange);
            font-size: 23px;
        }

        .stat-card h3 {
            color: var(--navy);
            font-weight: 800;
            margin-top: 15px;
        }

        .section-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            height: 100%;
        }

        .section-title {
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 20px;
        }

        .tracking-input {
            padding: 13px;
            border-radius: 9px;
        }

        .btn-orange {
            background: var(--orange);
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-orange:hover {
            background: #E8751D;
            color: white;
        }

        .feature-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 22px;
            text-decoration: none;
            display: block;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            transition: 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }

        .feature-icon {
            font-size: 28px;
            color: var(--orange);
            margin-bottom: 15px;
        }

        .feature-card h6 {
            color: var(--navy);
            font-weight: 700;
        }

        .feature-card p {
            color: #718096;
            font-size: 13px;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .sidebar .nav {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar .nav-link {
                font-size: 13px;
                padding: 8px 10px;
            }

            .menu-title {
                display: none;
            }

            .main-content {
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-3 col-lg-2 sidebar">

            <div class="brand">
                <i class="bi bi-lightning-charge-fill"></i>
                KILAT<span>EXPRESS</span>
            </div>

            <div class="menu-title">Menu Utama</div>

            <nav class="nav flex-column">
                <a href="<?= base_url('dashboard') ?>" class="nav-link active">
                    <i class="bi bi-grid"></i> Dashboard
                </a>

                <a href="#tracking" class="nav-link">
                    <i class="bi bi-geo-alt"></i> Lacak Pengiriman
                </a>

                <a href="#fitur" class="nav-link">
                    <i class="bi bi-box-seam"></i> Riwayat Pengiriman
                </a>

                <a href="#fitur" class="nav-link">
                    <i class="bi bi-chat-left-text"></i> Pengaduan
                </a>
            </nav>

            <div class="menu-title">Akun</div>

            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>

                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="col-md-9 col-lg-10 main-content">

            <!-- TOPBAR -->
            <div class="topbar">
                <div class="welcome">
                    <h2>Dashboard Customer</h2>
                    <p class="text-muted mb-0">
                        Selamat datang kembali di KILATEXPRESS.
                    </p>
                </div>

                <div class="text-end">
                    <span class="fw-bold text-dark">
                        <i class="bi bi-person-circle me-2"></i>
                        <?= esc(session()->get('name')) ?>
                    </span>
                </div>
            </div>

            <!-- WELCOME -->
            <div class="mb-4">
                <h4 class="fw-bold" style="color:#102A43;">
                    Halo, <?= esc(session()->get('name')) ?>!
                </h4>

                <p class="text-muted">
                    Kelola dan pantau pengiriman paketmu dengan mudah.
                </p>
            </div>

            <!-- STATISTIK -->
            <div class="row g-3 mb-4">

                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h3>0</h3>
                        <p class="text-muted mb-0">Total Pengiriman</p>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h3>0</h3>
                        <p class="text-muted mb-0">Dalam Pengiriman</p>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h3>0</h3>
                        <p class="text-muted mb-0">Paket Terkirim</p>
                    </div>
                </div>

            </div>

            <!-- TRACKING -->
            <div class="row g-4 mb-4" id="tracking">

                <div class="col-lg-7">
                    <div class="section-card">

                        <h5 class="section-title">
                            <i class="bi bi-search me-2"></i>
                            Lacak Pengiriman
                        </h5>

                        <p class="text-muted">
                            Masukkan nomor resi untuk mengetahui status paketmu.
                        </p>

                        <form id="trackingForm">
                            <div class="input-group">
                                <input type="text" id="resi"
                                       class="form-control tracking-input"
                                       placeholder="Contoh: KLT123456789"
                                       required>

                                <button type="submit" class="btn-orange">
                                    Lacak
                                </button>
                            </div>
                        </form>

                        <div id="trackingMessage" class="mt-3"></div>

                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="section-card">

                        <h5 class="section-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Informasi
                        </h5>

                        <p class="text-muted">
                            Pastikan nomor resi yang kamu masukkan benar
                            agar proses pelacakan dapat dilakukan.
                        </p>

                        <div class="p-3 rounded" style="background:#FFF0E4;">
                            <i class="bi bi-lightning-charge-fill me-2"
                               style="color:#FF8C32;"></i>
                            <span class="fw-semibold" style="color:#102A43;">
                                KILATEXPRESS
                            </span>
                            <p class="small text-muted mb-0 mt-2">
                                Pengiriman cepat, aman, dan terpercaya.
                            </p>
                        </div>

                    </div>
                </div>

            </div>

            <!-- FITUR -->
            <div id="fitur">

                <h5 class="section-title">Akses Cepat</h5>

                <div class="row g-3">

                    <div class="col-sm-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <h6>Riwayat Pengiriman</h6>
                            <p>Lihat daftar pengiriman paketmu.</p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-chat-left-text"></i>
                            </div>
                            <h6>Buat Pengaduan</h6>
                            <p>Sampaikan kendala terkait pengiriman.</p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <h6>Riwayat Pengaduan</h6>
                            <p>Pantau pengaduan yang pernah dibuat.</p>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="text-center text-muted mt-5 mb-3 small">
                &copy; <?= date('Y') ?> KILATEXPRESS. All Rights Reserved.
            </footer>

        </main>

    </div>
</div>

<script>
    document.getElementById('trackingForm').addEventListener('submit', function(e) {
        e.preventDefault();

        document.getElementById('trackingMessage').innerHTML =
            '<div class="alert alert-warning mb-0">' +
            'Fitur pelacakan belum terhubung dengan backend.' +
            '</div>';
    });
</script>

</body>
</html>