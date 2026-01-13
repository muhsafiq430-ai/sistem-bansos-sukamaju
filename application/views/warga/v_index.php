<div class="row mt-3">
    <div class="col-md-12">
        <h3>Daftar Data Warga</h3>
       <a href="<?= site_url('warga/tambah'); ?>" class="btn btn-primary mb-3">Tambah Data Warga</a>

        <?= $this->session->flashdata('message'); ?>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>Alamat</th>
                    <th>RT/RW</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($warga)) : ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data warga.</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; foreach ($warga as $w) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $w['nik']; ?></td>
                        <td><?= $w['nama_lengkap']; ?></td>
                        <td><?= $w['alamat']; ?></td>
                        <td><?= $w['rt_rw']; ?></td>
                        <td>
                            <a href="<?= base_url('warga/hapus/') . $w['id_warga']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>