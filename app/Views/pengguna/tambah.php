<?= $this->extend('layout/index'); ?>

<?= $this->section('page'); ?>
<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-end align-items-center">
            <button onclick="history.back()" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
        </div>

        <div class="card-body">
            <form action="<?= base_url('pengguna/tambah'); ?>" method="post">
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pengguna</label>
                            <input type="text" name="nama" id="nama" class="form-control form-control-sm" required>
                        </div>

                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="role" class="form-label">Akses</label>
                            <select class="form-control form-control-sm" name="role" id="role">
                                <option>---Pilih role---</option>
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                                <option value="dokter">Dokter</option>
                            </select>
                        </div>
                    </div>
                </div>



                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>