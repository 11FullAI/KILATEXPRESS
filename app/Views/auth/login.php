
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KILATEXPRESS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0">
                <div class="card-body p-4">

                    <h3 class="text-center fw-bold">KILATEXPRESS</h3>
                    <p class="text-center text-muted mb-4">
                        Login akun Anda
                    </p>

                    <?php
                    $errorMsg = $error ?? session()->getFlashdata('error');
                    if ($errorMsg): ?>
                        <div class="alert alert-danger">
                            <?= esc($errorMsg) ?>
                            <?php if (strpos($errorMsg, 'Terlalu banyak') !== false): ?>
                                <br><small>Silakan coba kembali beberapa saat lagi.</small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= esc(session()->getFlashdata('success')) ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('login/process') ?>" method="POST">

                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   value="<?= old('email') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <p class="text-center mt-3 mb-0">
                        Belum punya akun?
                        <a href="<?= base_url('register') ?>">Daftar sekarang</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
