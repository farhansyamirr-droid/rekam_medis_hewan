<?= $this->extend('layout/index'); ?>
<?= $this->section('page'); ?>

<div class="col-sm-12">
    <div class="card">
        <div class="card-body">

            <!-- NAV TAB ASLI (DISEMBUNYIKAN) -->
            <ul class="nav nav-pills mb-3 d-none" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active"
                       id="pills-home-tab"
                       data-toggle="pill"
                       href="#pills-home"
                       role="tab">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link"
                       id="pills-profile-tab"
                       data-toggle="pill"
                       href="#pills-profile"
                       role="tab">
                        Profile
                    </a>
                </li>
            </ul>

            <!-- TOMBOL YANG TERLIHAT UNTUK PINDAH TAB -->
            <div class="mb-3">
                <div class="btn-group" role="group">
                    <button type="button"
                            class="btn btn-primary"
                            id="btn-belum"
                            onclick="showBelum()">
                        Belum Dipanggil
                    </button>
                    <button type="button"
                            class="btn btn-outline-success"
                            id="btn-sudah"
                            onclick="showSudah()">
                        Sudah Dipanggil
                    </button>
                </div>
            </div>

            <!-- KONTEN TAB -->
            <div class="tab-content" id="pills-tabContent">

                <!-- TAB 1 : BELUM DIPANGGIL (HOME) -->
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel">

                    <h5 class="mb-3">Antrian Pasien</h5>

                    <?php if (session()->get('role') == 'dokter'): ?>
                        <a href="<?= base_url('antrian/ambil') ?>" class="btn btn-primary btn-sm mb-3">
                            Ambil 3 Pasien
                        </a>
                    <?php endif; ?>

                    <h6 class="mb-3">Belum Dipanggil</h6>

                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th>No Antrian</th>
                                <th>ID Hewan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($menunggu)): ?>
                                <?php $no = 1; foreach ($menunggu as $r): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($r['nomor_antrian']) ?></td>
                                        <td><?= esc($r['id_hewan']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Tidak ada antrian menunggu.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>

                <!-- TAB 2 : SUDAH DIPANGGIL (PROFILE) -->
                <div class="tab-pane fade" id="pills-profile" role="tabpanel">

                    <h5 class="mb-3">Sudah Dipanggil</h5>

                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th>No Antrian</th>
                                <th>ID Dokter</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dipanggil)): ?>
                                <?php $no2 = 1; foreach ($dipanggil as $r): ?>
                                    <tr>
                                        <td><?= $no2++ ?></td>
                                        <td><?= esc($r['nomor_antrian']) ?></td>
                                        <td><?= esc($r['id_dokter']) ?></td>

                                        <td>
                                            <?php if ($r['status'] == 'dipanggil'): ?>
                                                <span class="badge bg-primary">Dipanggil</span>
                                            <?php elseif ($r['status'] == 'selesai'): ?>
                                                <span class="badge bg-success">Selesai</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if (session()->get('role') == 'dokter'): ?>
                                                <a href="<?= base_url('antrian/selesai/'.$r['id_antrian']) ?>"
                                                   class="btn btn-success btn-sm"
                                                   onclick="return confirm('Tandai pasien ini selesai?')">
                                                    ✔ Selesai
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Belum ada pasien dipanggil.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>

            </div>
        </div>
    </div>
</div>

<!-- SCRIPT UNTUK PINDAH TAB (BOOTSTRAP 4 + jQuery) -->
<script>
    function showBelum() {
        $('#pills-home-tab').tab('show');

        $('#btn-belum').removeClass('btn-outline-primary').addClass('btn-primary');
        $('#btn-sudah').removeClass('btn-success').addClass('btn-outline-success');
    }

    function showSudah() {
        $('#pills-profile-tab').tab('show');

        $('#btn-sudah').removeClass('btn-outline-success').addClass('btn-success');
        $('#btn-belum').removeClass('btn-primary').addClass('btn-outline-primary');
    }
</script>
<script>
    // Auto refresh setiap 5 detik
    setInterval(function() {
        location.reload();
    }, 5000);
</script>

<?= $this->endSection(); ?>