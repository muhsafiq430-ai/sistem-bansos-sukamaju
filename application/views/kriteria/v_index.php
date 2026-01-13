<div class="row mt-3">
    <div class="col-md-12">
        <h3>Data Kriteria Ekonomi Warga</h3>
        <a href="<?= site_url('kriteria/tambah'); ?>" class="btn btn-warning mb-3">Input Kriteria Baru</a>

        <?= $this->session->flashdata('message'); ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Warga (NIK)</th>
                    <th>Penghasilan (C1)</th>
                    <th>Tanggungan (C2)</th>
                    <th>Luas Lantai (C3)</th>
                    <th>Dinding (C4)</th>
                    <th>Listrik (C5)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($kriteria)) : ?>
                    <tr><td colspan="8" class="text-center">Belum ada data kriteria yang diinput.</td></tr>
                <?php else : ?>
                    <?php $no = 1; foreach ($kriteria as $k) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <b><?= $k['nama_lengkap']; ?></b><br>
                            <small><?= $k['nik']; ?></small>
                        </td>
                        <td>Rp <?= number_format($k['penghasilan'],0,',','.'); ?></td>
                        <td><?= $k['jumlah_tanggungan']; ?> Org</td>
                        <td><?= $k['luas_lantai']; ?> m²</td>
                        <td><?= $k['jenis_dinding']; ?></td>
                        <td><?= $k['listrik_watt']; ?> Watt</td>
                        <td>
                            <a href="<?= site_url('kriteria/hapus/') . $k['id_kriteria']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>