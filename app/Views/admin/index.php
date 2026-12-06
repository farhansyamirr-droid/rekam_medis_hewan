<?= $this->extend('layout/login'); ?>

<?= $this->section('page'); ?>

<?php
// Jika belum login → tampilkan FORM LOGIN
if (!session()->get('admin')): 
?>

    <div class="col-md-6 offset-md-3 mt-5">
        <div class="card">
            <div class="card-header text-center">
                <h4>Login Admin</h4>
            </div>
            <div class="card-body">

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/login') ?>" method="POST">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>

<?php 
// Jika sudah login → tampilkan DASHBOARD ADMIN
else: 
?>

    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3>Dashboard Admin</h3>
            </div>
            <div class="card-body">
                <p>
                    Selamat datang di halaman Admin, 
                    <strong><?= session()->get('admin')->nama_admin ?></strong>!
                </p>

                <a href="<?= base_url('admin/logout') ?>" class="btn btn-danger btn-sm">
                    Logout
                </a>
            </div>
        </div>

        <!-- MENU MANAJEMEN DATA -->
        <div class="card">
            <div class="card-header">
                <h4>Manajemen Data</h4>
                <small>Silahkan pilih menu di bawah ini</small>
            </div>

            <div class="card-body">
                <div class="row">

                    <!-- Pemilik -->
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('pemilik') ?>" class="btn btn-primary w-100">
                            Manajemen Pemilik
                        </a>
                    </div>

                    <!-- Hewan -->
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('hewan') ?>" class="btn btn-primary w-100">
                            Manajemen Hewan
                        </a>
                    </div>

                    <!-- Dokter -->
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('dokter') ?>" class="btn btn-primary w-100">
                            Manajemen Dokter
                        </a>
                    </div>

                    <!-- Rekam Medis -->
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('rekammedis') ?>" class="btn btn-primary w-100">
                            Manajemen Rekam Medis
                        </a>
                    </div>

                    <!-- Obat -->
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('obat') ?>" class="btn btn-warning w-100">
                            Manajemen Obat
                        </a>
                    </div>

                    <!-- Detail Obat -->
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('detailobat') ?>" class="btn btn-warning w-100">
                            Manajemen Detail Obat
                        </a>
                    </div>

                    <!-- Pembayaran -->
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('pembayaran') ?>" class="btn btn-success w-100">
                            Manajemen Pembayaran
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

<?php endif; ?>

<?= $this->endSection(); ?>