<?= $this->extend('layout/index'); ?>

<?= $this->section('page'); ?>
<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-end align-items-center">
            <a href="<?= base_url('pengguna/tambah'); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

        <div class="card-body">
            <table class="table table-sm table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($model)): ?>
                        <?php $no = 1; foreach ($model as $o): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($o->nama) ?></td>
                                <td><?= esc($o->username) ?></td>
                                <td><?= esc($o->role) ?></td>
                                <td>
                                    <a href="<?= base_url('pengguna/ubah/'.$o->id_user) ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('pengguna/hapus/'.$o->id_user) ?>"
                                       onclick="return confirm('Yakin ingin hapus data ini?')"
                                       class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data obat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
