<?= $this->extend('layout/index'); ?>

<?= $this->section('page'); ?>
<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-end align-items-center">
            <a href="<?= base_url('pembayaran/tambah') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th style="width:5%;">No</th>
                        <th>ID Rekam</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Total</th>
                        <th style="width:15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($model)): ?>
                        <?php $no = 1; foreach ($model as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($p->id_rekam) ?></td>
                                <td><?= esc($p->tanggal_pembayaran) ?></td>
                                <td><?= esc($p->total) ?></td>
                                <td>
                                    <a href="<?= base_url('pembayaran/ubah/'.$p->id_pembayaran) ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Ubah
                                    </a>
                                    <a href="<?= base_url('pembayaran/hapus/'.$p->id_pembayaran) ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin hapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                    <a href="<?= base_url('pembayaran/detail/'.$p->id_pembayaran) ?>" 
                                    class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                     </a>
                                     </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data pembayaran.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
