<?= $this->extend('layout/index'); ?>

<?= $this->section('page'); ?>
<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5>Ubah Data Obat</h5>
            <button onclick="history.back()" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
        </div>

        <div class="card-body">
            <form action="<?= base_url('obat/ubah/' . $model->id_obat); ?>" method="post">
                <input type="hidden" name="id_obat" value="<?= $model->id_obat; ?>">

                <div class="mb-3">
                    <label for="nama_obat" class="form-label">Nama Obat</label>
                    <input type="text" name="nama_obat" id="nama_obat"
                           class="form-control" value="<?= esc($model->nama_obat); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" name="satuan" id="satuan"
                           class="form-control" value="<?= esc($model->satuan); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" id="stok"
                           class="form-control" value="<?= esc($model->stok); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" name="harga" id="harga"
                           class="form-control" value="<?= esc($model->harga); ?>" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
