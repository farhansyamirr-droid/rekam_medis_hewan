<?= $this->extend('layout/index'); ?>

<?= $this->section('page'); ?>
<div class="col-md-8 offset-md-2">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Ubah Pembayaran</h5>
        </div>
        <div class="card-body">
            <form method="post" action="<?= base_url('pembayaran/ubah/'.$model->id_pembayaran) ?>">
                <input type="hidden" name="id_pembayaran" value="<?= $model->id_pembayaran ?>">

                <div class="mb-3">
                    <label class="form-label">ID Rekam</label>
                    <input type="number" name="id_rekam" class="form-control" value="<?= esc($model->id_rekam) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_pembayaran" class="form-control" value="<?= esc($model->tanggal_pembayaran) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Total</label>
                    <input type="number" step="0.01" name="total" class="form-control" value="<?= esc($model->total) ?>">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('pembayaran') ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
