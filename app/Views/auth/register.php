<!DOCTYPE html>

<html lang="id"> 
    <head>     
        <meta charset="UTF-8">     
        <meta name="viewport" content="width=device-width, initial-scale=1.0">     
        <title>Register - KILATEXPRESS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
    body {
        background: #F4F7FB;
        font-family: Arial, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
    }

    .register-card {
        width: 100%;
        max-width: 1100px;
        background: white;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    }

    .left-panel {
        background: #102A43;
        color: white;
        padding: 55px 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .brand {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 65px;
    }

    .brand span {
        color: #FF8C32;
    }

    .brand-icon {
        font-size: 85px;
        color: #FF8C32;
        margin-bottom: 25px;
    }

    .left-panel h2 {
        font-size: 32px;
        font-weight: 800;
        line-height: 1.4;
    }

    .left-panel p {
        color: #D5E1EF;
        line-height: 1.8;
        margin-top: 15px;
    }

    .benefit {
        margin-top: 35px;
    }

    .benefit div {
        margin-bottom: 15px;
        color: #E5EDF5;
    }

    .benefit i {
        color: #FF8C32;
        margin-right: 12px;
    }

    .right-panel {
        padding: 45px 55px;
    }

    .right-panel h2 {
        color: #102A43;
        font-weight: 800;
        font-size: 30px;
    }

    .form-label {
        font-weight: 600;
        color: #102A43;
        margin-bottom: 8px;
    }

    .form-control {
        padding: 12px 15px;
        border-radius: 10px;
    }

    .form-control:focus {
        border-color: #FF8C32;
        box-shadow: 0 0 0 0.2rem rgba(255,140,50,0.15);
    }

    .btn-register {
        background: #FF8C32;
        color: white;
        border: none;
        padding: 13px;
        border-radius: 10px;
        font-weight: 700;
    }

    .btn-register:hover {
        background: #E8751D;
        color: white;
    }

    .login-link {
        color: #FF8C32;
        font-weight: 700;
        text-decoration: none;
    }

    .login-link:hover {
        color: #E8751D;
    }

    @media (max-width: 768px) {
        .left-panel {
            padding: 30px;
        }

        .brand {
            margin-bottom: 25px;
        }

        .brand-icon {
            font-size: 55px;
            margin-bottom: 10px;
        }

        .left-panel h2 {
            font-size: 25px;
        }

        .benefit {
            margin-top: 15px;
        }

        .right-panel {
            padding: 30px 22px;
        }
    }
</style>

</head>

<body>

<div class="register-card">     
    <div class="row g-0">
    <!-- PANEL KIRI -->
    <div class="col-md-6 left-panel">

        <div class="brand">
            <i class="bi bi-lightning-charge-fill"></i>
            KILAT<span>EXPRESS</span>
        </div>

        <i class="bi bi-box-seam brand-icon"></i>

        <h2>Bergabung Bersama KILATEXPRESS!</h2>

        <p>
            Buat akun sekarang dan nikmati kemudahan
            mengirim, mengelola, serta memantau paket
            kapan saja.
        </p>

        <div class="benefit">
            <div>
                <i class="bi bi-shield-check"></i>
                Pengiriman aman dan terpercaya
            </div>

            <div>
                <i class="bi bi-geo-alt"></i>
                Pelacakan pengiriman mudah
            </div>

            <div>
                <i class="bi bi-clock"></i>
                Informasi pengiriman lebih praktis
            </div>
        </div>

    </div>

    <!-- PANEL KANAN -->
    <div class="col-md-6 right-panel">

        <h2>Daftar Akun</h2>
        <p class="text-muted mb-4">
            Lengkapi informasi berikut untuk membuat akun.
        </p>

        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('register/process') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                       placeholder="Masukkan nama lengkap"
                       value="<?= old('name') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="Masukkan email"
                       value="<?= old('email') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Minimal 8 karakter"
                       minlength="8" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control"
                       placeholder="Masukkan nomor telepon"
                       value="<?= old('phone') ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control"
                          rows="3"
                          placeholder="Masukkan alamat lengkap"><?= old('address') ?></textarea>
            </div>

            <button type="submit" class="btn btn-register w-100">
                <i class="bi bi-person-plus me-2"></i>
                Daftar Sekarang
            </button>

        </form>

        <p class="text-center mt-4 mb-2 text-muted">
            Sudah punya akun?
            <a href="<?= base_url('login') ?>" class="login-link">
                Login Sekarang
            </a>
        </p>

        <div class="text-center mt-3">
            <a href="<?= base_url('/') ?>" class="text-muted text-decoration-none">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

</div>

</body>
</html>
