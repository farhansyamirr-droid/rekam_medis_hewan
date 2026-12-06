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
                        <h5 class="mb-0">Edit Rekam Medis</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('rekam_medis/update/' . $rekam_medis['id_rekam']) ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Periksa</label>
                                <input type="date" name="tanggal_periksa" class="form-control" value="<?= esc($rekam_medis['tanggal_periksa']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hewan</label>
                                <select name="id_hewan" class="form-select" required>
                                    <option value="">-- Pilih Hewan --</option>
                                    <?php foreach ($hewan as $h): ?>
                                        <option value="<?= $h['id_hewan'] ?>" <?= ($h['id_hewan'] == $rekam_medis['id_hewan']) ? 'selected' : '' ?>>
                                            <?= esc($h['nama_hewan']) ?> (Pemilik: <?= esc($h['nama_pemilik'] ?? '-') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Dokter Pemeriksa</label>
                                <select name="id_dokter" class="form-select" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    <?php foreach ($dokter as $d): ?>
                                        <option value="<?= $d['id_dokter'] ?>" <?= ($d['id_dokter'] == $rekam_medis['id_dokter']) ? 'selected' : '' ?>>
                                            <?= esc($d['nama_dokter']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keluhan</label>
                                <textarea name="keluhan" class="form-control" rows="2" required><?= esc($rekam_medis['keluhan']) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Diagnosa</label>
                                <textarea name="diagnosa" class="form-control" rows="2" required><?= esc($rekam_medis['diagnosa']) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tindakan</label>
                                <textarea name="tindakan" class="form-control" rows="2" required><?= esc($rekam_medis['tindakan']) ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="<?= base_url('rekam_medis') ?>" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>