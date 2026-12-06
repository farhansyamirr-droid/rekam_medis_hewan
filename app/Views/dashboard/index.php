<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(rgba(0, 0, 0, 0.35), rgba(0, 0, 0, 0.35)), url('<?= base_url('img/bg-klinik.jpg') ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .center-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .card-welcome {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(4px);
            max-width: 650px;
            width: 100%;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">Klinik Hewan</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pemilik') ?>">Data Pemilik</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('hewan') ?>">Data Hewan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dokter') ?>">Data Dokter</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('obat') ?>">Data Obat</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('rekam_medis') ?>">Rekam Medis</a></li>
                </ul>
                <span class="navbar-text text-white me-3">
                    Halo, <strong><?= esc($nama) ?></strong> (<?= esc($role) ?>)
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="center-wrapper">
        <div class="card card-welcome shadow">
            <div class="card-body p-4 text-center">
                <h4>Selamat Datang di Sistem Rekam Medis Hewan</h4>
                <p class="text-muted mb-0">Silakan pilih menu di atas untuk mengelola data klinik.</p>
            </div>
        </div>
    </div>
</body>
</html>