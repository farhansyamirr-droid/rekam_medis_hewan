<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<?php include(APPPATH.'Views/layout/sidebar_petugas.php'); ?>

<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-3">Dashboard Petugas</h3>

        <div class="row">

            <!-- Nomor Antrian Saat Ini -->
            <div class="col-md-4">
                <div class="card bg-primary text-white p-3">
                    <h5>Nomor Antrian</h5>
                    <h2><?= $nomor_antrian ?></h2>
                </div>
            </div>

            <!-- Hewan Menunggu -->
            <div class="col-md-4">
                <div class="card bg-warning text-white p-3">
                    <h5>Hewan Menunggu</h5>
                    <h2><?= $jumlah_menunggu ?></h2>
                </div>
            </div>

            <!-- Rekam Medis Hari Ini -->
            <div class="col-md-4">
                <div class="card bg-success text-white p-3">
                    <h5>Rekam Medis Hari Ini</h5>
                    <h2><?= $rekam_hari_ini ?></h2>
                </div>
            </div>

        </div>

        <div class="mt-4">
            <a href="<?= base_url('petugas/panggil') ?>" class="btn btn-lg btn-danger">
                🚨 PANGGIL ANTRIAN
            </a>
        </div>

    </div>
</div>

</body>
</html>