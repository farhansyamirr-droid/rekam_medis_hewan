<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">Klinik Hewan</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pemilik') ?>">Data Pemilik</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('hewan') ?>">Data Hewan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dokter') ?>">Data Dokter</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('obat') ?>">Data Obat</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('rekam_medis') ?>">Rekam Medis</a></li>
                </ul>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Data Hewan</h4>
            <a href="<?= base_url('hewan/create') ?>" class="btn btn-primary">+ Tambah Hewan</a>
        </div>

        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('pesan') ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Hewan</th>
                            <th>Jenis</th>
                            <th>Ras</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>Pemilik</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($hewan)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada data hewan.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($hewan as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama_hewan']) ?></td>
                                    <td><?= esc($row['jenis']) ?></td>
                                    <td><?= esc($row['ras']) ?></td>
                                    <td><?= esc($row['jenis_kelamin']) ?></td>
                                    <td><?= esc($row['tanggal_lahir']) ?></td>
                                    <td><?= esc($row['nama_pemilik'] ?? '-') ?></td>
                                    <td>
                                        <a href="<?= base_url('hewan/edit/' . $row['id_hewan']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="<?= base_url('hewan/delete/' . $row['id_hewan']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>