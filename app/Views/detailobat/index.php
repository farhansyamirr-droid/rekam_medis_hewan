<?= $this->extend('layout/index'); ?>

<?= $this->section('page'); ?>
<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-end align-items-center">
            <a href="<?= base_url('detailobat/tambah'); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Obat</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Tanggal Masuk</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($model)): ?>
                        <?php $no = 1; foreach ($model as $d): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($d->nama_obat) ?></td>
                                <td><?= esc($d->stok) ?></td>
                                <td><?= esc($d->satuan) ?></td>
                                <td><?= esc($d->tanggal_masuk) ?></td>
                                <td><?= esc($d->keterangan) ?></td>
                                <td>
                                    <a href="<?= base_url('detailobat/ubah/'.$d->id_detailobat) ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Ubah
                                    </a>
                                    <a href="<?= base_url('detailobat/hapus/'.$d->id_detailobat) ?>"
                                       onclick="return confirm('Yakin ingin hapus data ini?')"
                                       class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data detail obat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
