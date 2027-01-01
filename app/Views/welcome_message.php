<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KILATEXPRESS - Solusi Pengiriman Terpercaya</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #102A43;
            --blue: #1D4E89;
            --orange: #FF8C32;
            --light: #F4F7FB;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            color: var(--navy);
            background: white;
        }

        /* NAVBAR */

        .navbar {
            background: white;
            padding: 18px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: var(--navy);
        }

        .navbar-brand span {
            color: var(--orange);
        }

        .nav-link {
            color: var(--navy);
            font-weight: 500;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: var(--orange);
        }

        .btn-login {
            border: 2px solid var(--navy);
            color: var(--navy);
            border-radius: 8px;
            padding: 9px 22px;
            font-weight: 600;
        }

        .btn-register {
            background: var(--orange);
            color: white;
            border-radius: 8px;
            padding: 11px 22px;
            font-weight: 600;
            border: none;
        }

        .btn-register:hover {
            background: #e8751e;
            color: white;
        }

        /* HERO */

        .hero {
            background: var(--light);
            padding: 90px 0;
        }

        .hero-label {
            display: inline-block;
            background: #fff0e4;
            color: #e8751e;
            padding: 9px 18px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--orange);
        }

        .hero p {
            color: #64748b;
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-image {
            background: white;
            border-radius: 25px;
            min-height: 350px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(16,42,67,0.08);
        }

        .hero-image i {
            font-size: 180px;
            color: var(--orange);
        }

        /* TRACKING */

        .tracking-section {
            padding: 70px 0;
        }

        .tracking-card {
            background: var(--navy);
            color: white;
            padding: 40px;
            border-radius: 18px;
        }

        .tracking-card h2 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .tracking-card p {
            color: #cbd5e1;
        }

        .tracking-input {
            height: 55px;
            border-radius: 8px;
            border: none;
            padding: 15px;
        }

        .tracking-button {
            height: 55px;
            background: var(--orange);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0 25px;
            font-weight: 600;
        }

        .tracking-button:hover {
            background: #e8751e;
        }

        /* SERVICES */

        .services-section {
            background: var(--light);
            padding: 80px 0;
        }

        .section-title {
            font-weight: 800;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .section-description {
            color: #64748b;
            margin-bottom: 45px;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            height: 100%;
            transition: 0.3s;
            border: 1px solid #edf0f5;
        }

        .service-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(16,42,67,0.08);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            background: #fff0e4;
            color: var(--orange);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .service-card h5 {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .service-card p {
            color: #64748b;
            line-height: 1.7;
        }

        /* ADVANTAGES */

        .advantages {
            padding: 80px 0;
        }

        .advantage-item {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .advantage-icon {
            color: var(--orange);
            font-size: 25px;
        }

        .advantage-item h5 {
            font-weight: 700;
        }

        .advantage-item p {
            color: #64748b;
        }

        /* CTA */

        .cta {
            background: var(--navy);
            color: white;
            padding: 65px 20px;
            text-align: center;
        }

        .cta h2 {
            font-weight: 800;
            margin-bottom: 15px;
        }

        .cta p {
            color: #cbd5e1;
            margin-bottom: 25px;
        }

        /* FOOTER */

        footer {
            background: #091C2F;
            color: white;
            padding: 55px 0 20px;
        }

        footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
        }

        footer p, footer a {
            color: #aab8c5;
            text-decoration: none;
            line-height: 2;
        }

        footer a:hover {
            color: var(--orange);
        }

        .footer-bottom {
            border-top: 1px solid #294057;
            margin-top: 35px;
            padding-top: 20px;
            text-align: center;
            color: #aab8c5;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .hero {
                padding: 55px 0;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-image {
                margin-top: 35px;
                min-height: 230px;
            }

            .hero-image i {
                font-size: 120px;
            }

            .tracking-card {
                padding: 25px;
            }

            .section-title {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand" href="/">
                <i class="bi bi-lightning-charge-fill"></i>
                KILAT<span>EXPRESS</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Layanan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#keunggulan">Keunggulan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>

                </ul>

                <div class="d-flex gap-2">

                    <a href="/login" class="btn btn-login">
                        Login
                    </a>

                    <a href="/register" class="btn btn-register">
                        Daftar
                    </a>

                </div>

            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->

    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <span class="hero-label">
                        <i class="bi bi-lightning-fill"></i>
                        Pengiriman Lebih Mudah
                    </span>

                    <h1>
                        Kirim Paket Lebih
                        <span>Cepat & Aman</span>
                        Bersama Kami
                    </h1>

                    <p>
                        KILATEXPRESS hadir sebagai solusi pengiriman
                        barang yang praktis, aman, dan terpercaya.
                        Pantau perjalanan paketmu dengan mudah.
                    </p>

                    <a href="#tracking" class="btn btn-register">
                        Lacak Paket
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

                <div class="col-lg-6">

                    <div class="hero-image">

                        <i class="bi bi-truck-front-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- TRACKING SECTION -->

    <section class="tracking-section" id="tracking">

        <div class="container">

            <div class="tracking-card">

                <div class="text-center mb-4">

                    <h2>
                        <i class="bi bi-box-seam"></i>
                        Lacak Pengiriman
                    </h2>

                    <p>
                        Masukkan nomor resi untuk mengetahui status pengiriman paketmu.
                    </p>

                </div>

                <form id="trackingForm">

                    <div class="row justify-content-center">

                        <div class="col-lg-8 mb-3 mb-lg-0">

                            <input
                                type="text"
                                class="form-control tracking-input"
                                id="resi"
                                placeholder="Masukkan nomor resi pengiriman"
                                required
                            >

                        </div>

                        <div class="col-lg-2">

                            <button type="submit" class="tracking-button w-100">

                                <i class="bi bi-search"></i>
                                Lacak

                            </button>

                        </div>

                    </div>

                </form>

                <div id="trackingMessage" class="text-center mt-3"></div>

            </div>

        </div>

    </section>


    <!-- SERVICES SECTION -->

    <section class="services-section" id="layanan">

        <div class="container">

            <div class="text-center">

                <h2 class="section-title">
                    Layanan Kami
                </h2>

                <p class="section-description">
                    Pilihan layanan pengiriman untuk memenuhi kebutuhanmu.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="service-card">

                        <div class="service-icon">
                            <i class="bi bi-truck"></i>
                        </div>

                        <h5>Pengiriman Reguler</h5>

                        <p>
                            Solusi pengiriman paket dengan biaya
                            terjangkau untuk kebutuhan sehari-hari.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="service-card">

                        <div class="service-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>

                        <h5>Pengiriman Express</h5>

                        <p>
                            Layanan pengiriman lebih cepat untuk
                            paket yang membutuhkan prioritas.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="service-card">

                        <div class="service-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <h5>Pengiriman Barang</h5>

                        <p>
                            Membantu pengiriman berbagai jenis
                            barang dengan penanganan yang tepat.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ADVANTAGES SECTION -->

    <section class="advantages" id="keunggulan">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">

                    <h2 class="section-title">
                        Mengapa Memilih KILATEXPRESS?
                    </h2>

                    <p class="section-description">
                        Kami berkomitmen memberikan pengalaman
                        pengiriman yang mudah dan nyaman.
                    </p>

                    <div class="advantage-item">

                        <i class="bi bi-shield-check advantage-icon"></i>

                        <div>
                            <h5>Pengiriman Aman</h5>
                            <p>
                                Paket ditangani dengan memperhatikan keamanan.
                            </p>
                        </div>

                    </div>

                    <div class="advantage-item">

                        <i class="bi bi-clock-history advantage-icon"></i>

                        <div>
                            <h5>Proses Praktis</h5>
                            <p>
                                Kemudahan dalam mengakses informasi pengiriman.
                            </p>
                        </div>

                    </div>

                    <div class="advantage-item">

                        <i class="bi bi-geo-alt advantage-icon"></i>

                        <div>
                            <h5>Pelacakan Paket</h5>
                            <p>
                                Pantau status perjalanan paket melalui nomor resi.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="hero-image">

                        <i class="bi bi-box2-heart-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CTA SECTION -->

    <section class="cta">

        <div class="container">

            <h2>Siap Mengirim Paket Bersama Kami?</h2>

            <p>
                Bergabunglah dengan KILATEXPRESS dan nikmati
                kemudahan layanan pengiriman.
            </p>

            <a href="/register" class="btn btn-register">
                Buat Akun Sekarang
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </section>


    <!-- FOOTER -->

    <footer id="kontak">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-4">

                    <h5>
                        <i class="bi bi-lightning-charge-fill"></i>
                        KILATEXPRESS
                    </h5>

                    <p>
                        Solusi pengiriman yang praktis,
                        aman, dan terpercaya.
                    </p>

                </div>

                <div class="col-lg-4">

                    <h5>Navigasi</h5>

                    <p>
                        <a href="/">Beranda</a><br>
                        <a href="#layanan">Layanan</a><br>
                        <a href="#keunggulan">Keunggulan</a>
                    </p>

                </div>

                <div class="col-lg-4">

                    <h5>Akun</h5>

                    <p>
                        <a href="/login">Login</a><br>
                        <a href="/register">Register</a>
                    </p>

                </div>

            </div>

            <div class="footer-bottom">

                <p>
                    &copy; <?= date('Y') ?> KILATEXPRESS.
                    All Rights Reserved.
                </p>

            </div>

        </div>

    </footer>


    <!-- BOOTSTRAP JAVASCRIPT -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        // Tracking sementara, menunggu integrasi backend.

        document.getElementById('trackingForm').addEventListener('submit', function(e) {

            e.preventDefault();

            const resi = document.getElementById('resi').value.trim();

            document.getElementById('trackingMessage').innerHTML =
                '<span class="text-warning">Fitur pelacakan belum terhubung dengan backend.</span>';

        });

    </script>

</body>
</html>