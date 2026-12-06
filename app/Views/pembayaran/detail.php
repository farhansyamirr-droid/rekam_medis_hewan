<?= $this->extend('layout/index'); ?>

<?= $this->section('page'); ?>

<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h5>Detail Pembayaran</h5>
        </div>

        <div class="card-body">

            <h6 class="fw-bold">Informasi Pembayaran</h6>
            <table class="table table-bordered">
                <tr><th>ID Pembayaran</th><td><?= $model->id_pembayaran ?></td></tr>
                <tr><th>ID Rekam</th><td><?= $model->id_rekam ?></td></tr>
                <tr><th>Tanggal Pembayaran</th><td><?= $model->tanggal_pembayaran ?></td></tr>
                <tr><th>Total</th><td><?= $model->total ?></td></tr>
            </table>

            <h6 class="fw-bold mt-4">Informasi Rekam Medis</h6>
            <table class="table table-bordered">
                <tr><th>Tanggal Periksa</th><td><?= $model->tanggal_periksa ?></td></tr>
                <tr><th>Keluhan</th><td><?= $model->keluhan ?></td></tr>
                <tr><th>Diagnosa</th><td><?= $model->diagnosa ?></td></tr>
                <tr><th>Tindakan</th><td><?= $model->tindakan ?></td></tr>
            </table>

            <h6 class="fw-bold mt-4">Informasi Hewan</h6>
            <table class="table table-bordered">
                <tr><th>Nama Hewan</th><td><?= $model->nama_hewan ?></td></tr>
                <tr><th>Jenis</th><td><?= $model->jenis ?></td></tr>
                <tr><th>Ras</th><td><?= $model->ras ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?= $model->jenis_kelamin ?></td></tr>
                <tr><th>Tanggal Lahir</th><td><?= $model->tanggal_lahir ?></td></tr>
            </table>

            <h6 class="fw-bold mt-4">Informasi Pemilik</h6>
            <table class="table table-bordered">
                <tr><th>Nama Pemilik</th><td><?= $model->nama_pemilik ?></td></tr>
                <tr><th>No. Telepon</th><td><?= $model->telp_pemilik ?></td></tr>
                <tr><th>Alamat</th><td><?= $model->alamat ?></td></tr>
            </table>

            <h6 class="fw-bold mt-4">Informasi Dokter</h6>
            <table class="table table-bordered">
                <tr><th>Nama Dokter</th><td><?= $model->nama_dokter ?></td></tr>
                <tr><th>Spesialisasi</th><td><?= $model->spesialisasi ?></td></tr>
                <tr><th>No Telepon</th><td><?= $model->telp_dokter ?></td></tr>
            </table>

            <a href="<?= base_url('pembayaran') ?>" class="btn btn-secondary mt-3">
                Kembali
            </a>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>
