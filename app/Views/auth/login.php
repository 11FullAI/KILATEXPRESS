<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | KILATEXPRESS</title>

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
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--light);
            min-height: 100vh;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(16,42,67,0.12);
        }

        /* LEFT PANEL */

        .brand-panel {
            background: var(--navy);
            color: white;
            min-height: 580px;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-logo {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 55px;
        }

        .brand-logo span {
            color: var(--orange);
        }

        .brand-icon {
            font-size: 110px;
            color: var(--orange);
            margin-bottom: 25px;
        }

        .brand-panel h2 {
            font-size: 34px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .brand-panel p {
            color: #cbd5e1;
            line-height: 1.8;
        }

        .brand-feature {
            margin-top: 30px;
        }

        .brand-feature div {
            margin-bottom: 15px;
            color: #e2e8f0;
        }

        .brand-feature i {
            color: var(--orange);
            margin-right: 10px;
        }

        /* RIGHT PANEL */

        .form-panel {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-panel h2 {
            font-weight: 800;
            color: var(--navy);
            font-size: 30px;
            margin-bottom: 10px;
        }

        .form-description {
            color: #64748b;
            margin-bottom: 35px;
        }

        .form-label {
            color: var(--navy);
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-group {
            border: 1px solid #dce3eb;
            border-radius: 9px;
            overflow: hidden;
        }

        .input-group:focus-within {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(255,140,50,0.12);
        }

        .input-group-text {
            background: white;
            border: none;
            color: #8292a3;
            padding-left: 15px;
        }

        .form-control {
            border: none;
            height: 50px;
            box-shadow: none !important;
        }

        .password-toggle {
            border: none;
            background: white;
            color: #64748b;
            padding: 0 15px;
        }

        .password-toggle:hover {
            color: var(--orange);
        }

        .btn-login {
            background: var(--orange);
            color: white;
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 9px;
            font-weight: 700;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #e8751e;
            color: white;
            transform: translateY(-2px);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
        }

        .register-link a {
            color: var(--orange);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: inline-block;
            margin-top: 25px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        .back-home:hover {
            color: var(--orange);
        }

        /* RESPONSIVE */

        @media (max-width: 767px) {

            .login-wrapper {
                padding: 20px 12px;
            }

            .login-container {
                border-radius: 15px;
            }

            .brand-panel {
                min-height: auto;
                padding: 30px 25px;
                text-align: center;
            }

            .brand-logo {
                margin-bottom: 15px;
                font-size: 23px;
            }

            .brand-icon {
                font-size: 65px;
                margin-bottom: 10px;
            }

            .brand-panel h2 {
                font-size: 23px;
            }

            .brand-panel p {
                font-size: 14px;
            }

            .brand-feature {
                display: none;
            }

            .form-panel {
                padding: 35px 25px;
            }

            .form-panel h2 {
                font-size: 25px;
            }
        }
    </style>

</head>

<body>

<div class="login-wrapper">

    <div class="login-container">

        <div class="row g-0">

            <!-- BRAND PANEL -->

            <div class="col-md-6">

                <div class="brand-panel">

                    <div class="brand-logo">
                        <i class="bi bi-lightning-charge-fill"></i>
                        KILAT<span>EXPRESS</span>
                    </div>

                    <div class="brand-icon">
                        <i class="bi bi-truck-front-fill"></i>
                    </div>

                    <h2>
                        Pengiriman Cepat,
                        Aman dan Terpercaya.
                    </h2>

                    <p>
                        Masuk ke akun KILATEXPRESS untuk menikmati
                        kemudahan mengelola dan memantau pengiriman paket.
                    </p>

                    <div class="brand-feature">

                        <div>
                            <i class="bi bi-shield-check"></i>
                            Pengiriman aman
                        </div>

                        <div>
                            <i class="bi bi-geo-alt"></i>
                            Pelacakan pengiriman
                        </div>

                        <div>
                            <i class="bi bi-clock-history"></i>
                            Informasi pengiriman
                        </div>

                    </div>

                </div>

            </div>


            <!-- LOGIN FORM -->

            <div class="col-md-6">

                <div class="form-panel">

                    <h2>Selamat Datang!</h2>

                    <p class="form-description">
                        Silakan login untuk melanjutkan.
                    </p>


                    <!-- ERROR MESSAGE -->

                    <?php if (session()->getFlashdata('error')): ?>

                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <?= esc(session()->getFlashdata('error')) ?>
                        </div>

                    <?php endif; ?>


                    <!-- SUCCESS MESSAGE -->

                    <?php if (session()->getFlashdata('success')): ?>

                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            <?= esc(session()->getFlashdata('success')) ?>
                        </div>

                    <?php endif; ?>


                    <form action="<?= base_url('login/process') ?>" method="POST">

                        <?= csrf_field() ?>


                        <!-- EMAIL -->

                        <div class="mb-4">

                            <label class="form-label">
                                Alamat Email
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Masukkan email Anda"
                                    value="<?= esc(old('email')) ?>"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                        </div>


                        <!-- PASSWORD -->

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    id="togglePassword"
                                    aria-label="Tampilkan password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                        </div>


                        <!-- LOGIN BUTTON -->

                        <button type="submit" class="btn-login">

                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login Sekarang

                        </button>

                    </form>


                    <div class="register-link">

                        Belum punya akun?

                        <a href="<?= base_url('register') ?>">
                            Daftar Sekarang
                        </a>

                    </div>


                    <div class="text-center">

                        <a href="<?= base_url('/') ?>" class="back-home">

                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali ke Beranda

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- JAVASCRIPT -->

<script>

    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');

    toggleButton.addEventListener('click', function () {

        if (passwordInput.type === 'password') {

            passwordInput.type = 'text';

            toggleButton.innerHTML = '<i class="bi bi-eye-slash"></i>';

            toggleButton.setAttribute('aria-label', 'Sembunyikan password');

        } else {

            passwordInput.type = 'password';

            toggleButton.innerHTML = '<i class="bi bi-eye"></i>';

            toggleButton.setAttribute('aria-label', 'Tampilkan password');

        }

    });

</script>

</body>
</html>