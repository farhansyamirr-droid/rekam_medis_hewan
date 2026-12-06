<?= $this->extend('layout/login'); ?>
<?= $this->section('page'); ?>

<div class="page-body">
    <div class="container">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, Admin</p>

        <div class="row">
            <div class="col-md-4">
                <div class="card p-3">
                    <h4>Total Hewan</h4>
                    <p><?= $jumlahHewan; ?></p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <h4>Total Dokter</h4>
                    <p><?= $jumlahDokter; ?></p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <h4>Total Rekam Medis</h4>
                    <p><?= $jumlahRekam; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>