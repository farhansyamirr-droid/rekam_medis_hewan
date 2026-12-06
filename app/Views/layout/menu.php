<nav class="pcoded-navbar">
    <div class="navbar-wrapper">
        <div class="navbar-content scroll-div">

            <ul class="nav pcoded-inner-navbar">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="<?= base_url('dashboard'); ?>" class="nav-link">
                        <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Dashboard</span>
                    </a>
                </li>

                <?php if (session()->get('role') == 'admin'): ?>
                    <!-- Dokter -->
                    <li class="nav-item">
                        <a href="<?= base_url('pengguna'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-users"></i></span>
                            <span class="pcoded-mtext">Pengguna</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('dokter'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-stethoscope"></i></span>
                            <span class="pcoded-mtext">Dokter</span>
                        </a>
                    </li>
                    <!-- Pemilik -->
                    <li class="nav-item">
                        <a href="<?= base_url('pemilik'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-user"></i></span>
                            <span class="pcoded-mtext">Pemilik</span>
                        </a>
                    </li>
                    <!-- Obat -->
                    <li class="nav-item">
                        <a href="<?= base_url('obat'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-capsules"></i></span>
                            <span class="pcoded-mtext">Obat</span>
                        </a>
                    </li>
                    <!-- Detail Obat -->
                    <li class="nav-item">
                        <a href="<?= base_url('detailobat'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-pills"></i></span>
                            <span class="pcoded-mtext">Detail Obat</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (session()->get('role') == 'petugas'): ?>
                    <!-- Rekam Medis -->
                    <li class="nav-item">
                        <a href="<?= base_url('rekammedis'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-notes-medical"></i></span>
                            <span class="pcoded-mtext">Pendaftaran</span>
                        </a>
                    </li>
    
                    <!-- Pembayaran -->
                    <li class="nav-item">
                        <a href="<?= base_url('pembayaran'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-money-bill-wave"></i></span>
                            <span class="pcoded-mtext">Pembayaran</span>
                        </a>
                    </li>
                <?php endif; ?>

                 <?php if (session()->get('role') == 'dokter'): ?>
                     <li class="nav-item">
                        <a href="<?= base_url('rekammedis'); ?>" class="nav-link">
                            <span class="pcoded-micon"><i class="fas fa-notes-medical"></i></span>
                            <span class="pcoded-mtext">Rekam Medis</span>
                        </a>
                    </li>
                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>