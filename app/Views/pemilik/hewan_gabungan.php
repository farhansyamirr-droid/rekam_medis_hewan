<h2>Data Pemilik & Hewan</h2>

<?php foreach ($pemilik as $p): ?>
    <div style="border:1px solid #aaa; padding:10px; margin:10px 0;">
        <h3><?= $p['nama_pemilik'] ?> (<?= $p['email'] ?>)</h3>
        <p>Alamat: <?= $p['alamat'] ?></p>
        <p>No HP: <?= $p['no_hp'] ?></p>

        <a href="<?= base_url('pemilik/ubah/' . $p['id_pemilik']) ?>">Ubah Pemilik</a> |
        <a href="<?= base_url('hewan/tambah?id=' . $p['id_pemilik']) ?>">Tambah Hewan</a>

        <h4>Hewan:</h4>
        <ul>
            <?php if (!empty($hewan[$p['id_pemilik']])): ?>
                <?php foreach ($hewan[$p['id_pemilik']] as $h): ?>
                    <li>
                        <?= $h['nama_hewan'] ?> - <?= $h['jenis'] ?>  
                        <a href="<?= base_url('hewan/ubah/' . $h['id_hewan']) ?>">Ubah</a>
                    </li>
                <?php endforeach ?>
            <?php else: ?>
                <li>Tidak ada hewan.</li>
            <?php endif ?>
        </ul>
    </div>
<?php endforeach ?>
