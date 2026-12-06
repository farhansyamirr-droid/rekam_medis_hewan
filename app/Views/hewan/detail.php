<?= $this->extend('layout/index') ?>
<?= $this->section('page') ?>

<div class="card">
    <div class="card-body">

        <h3>detailHewanMilik: <b><?= $pemilik->pemilik ?></b></h3>

        <p>
            Email: <?= $pemilik->email ?><br>
            Alamat: <?= $pemilik->alamat ?><br>
            No Telp: <?= $pemilik->no_telp ?>
        </p>

        <hr>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Hewan</th>
                    <th>Jenis Hewan</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                </tr>
                 <h5 class="m-b-10"><?= $title ?></h5>
            </thead>

            <tbody>
                <?php if (!empty($hewan)): ?>
                    <?php $no = 1; foreach ($hewan as $h): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $h->nama_hewan ?></td>
                        <td><?= $h->jenis ?></td>
                        <td><?= $h->jenis_kelamin ?></td>
                        <td><?= $h->tanggal_lahir ?></td>
                    </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada hewan terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="<?= base_url('pemilik') ?>" class="btn btn-secondary mt-3">Kembali</a>

    </div>
</div>

<?= $this->endSection() ?>