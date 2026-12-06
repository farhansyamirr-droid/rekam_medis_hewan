<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Rekam Medis Hewan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .card-login {
            max-width: 400px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            background-color: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(5px);
        }
    </style>
</head>
<body>
    <div class="card card-login shadow-lg border-0">
        <div class="card-header bg-primary text-white text-center py-4">
            <h4 class="mb-1 fw-bold">Klinik Hewan</h4>
            <small class="opacity-75">Sistem Informasi Rekam Medis</small>
        </div>
        <div class="card-body p-4">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 text-center">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Login</button>
            </form>
        </div>
    </div>
</body>
</html>