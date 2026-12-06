<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">Edit Data Hewan</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('hewan/update/' . $hewan['id_hewan']) ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Pemilik</label>
                                <select name="id_pemilik" class="form-select" required>
                                    <option value="">-- Pilih Pemilik --</option>
                                    <?php foreach ($pemilik as $p): ?>
                                        <option value="<?= $p['id_pemilik'] ?>" <?= ($p['id_pemilik'] == $hewan['id_pemilik']) ? 'selected' : '' ?>>
                                            <?= esc($p['nama_pemilik']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Hewan</label>
                                <input type="text" name="nama_hewan" class="form-control" value="<?= esc($hewan['nama_hewan']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Hewan</label>
                                <input type="text" name="jenis" class="form-control" value="<?= esc($hewan['jenis']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ras</label>
                                <input type="text" name="ras" class="form-control" value="<?= esc($hewan['ras']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="Jantan" <?= ($hewan['jenis_kelamin'] == 'Jantan') ? 'selected' : '' ?>>Jantan</option>
                                    <option value="Betina" <?= ($hewan['jenis_kelamin'] == 'Betina') ? 'selected' : '' ?>>Betina</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= esc($hewan['tanggal_lahir']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="<?= base_url('hewan') ?>" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>