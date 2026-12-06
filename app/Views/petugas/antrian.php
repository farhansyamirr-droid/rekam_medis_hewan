<!DOCTYPE html>
<html lang="en">
<head>
    <title>Antrian Hewan</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<?php include(APPPATH.'Views/layout/sidebar_petugas.php'); ?>

<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-3">Daftar Antrian Hewan</h3>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Antrian</th>
                    <th>ID Hewan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach ($antrian as $a): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $a->nomor ?></td>
                    <td><?= $a->id_hewan ?></td>
                    <td><?= ucfirst($a->status) ?></td>
                    <td>
                        <?php if ($a->status == 'menunggu'): ?>
                            <a href="<?= base_url('petugas/panggil?id=' . $a->id_antrian) ?>" 
                               class="btn btn-primary btn-sm">
                                Panggil
                            </a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>