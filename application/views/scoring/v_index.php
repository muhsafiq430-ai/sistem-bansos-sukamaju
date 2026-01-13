<div class="row mt-3">
    <div class="col-md-12">
        <h3>Hasil Perankingan (Smart Scoring)</h3>
        
        <div class="alert alert-info">
            Klik tombol di bawah ini untuk menghitung ulang skor berdasarkan data kriteria terbaru.
        </div>
        
       <a href="<?= site_url('scoring/hitung'); ?>" class="btn btn-success mb-3">
    <strong>🔄 PROSES HITUNG</strong>
</a>

<a href="<?= site_url('laporan'); ?>" target="_blank" class="btn btn-secondary mb-3 float-end">
    🖨️ CETAK PDF / PRINT
</a>
        <?= $this->session->flashdata('message'); ?>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Ranking</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>Total Skor</th>
                            <th>Status Kelayakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($hasil)) : ?>
                            <tr><td colspan="5" class="text-center">Belum ada hasil. Klik tombol Proses Hitung.</td></tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($hasil as $h) : ?>
                            <tr class="<?= ($h['status_akhir'] == 'Sangat Layak') ? 'table-success' : ''; ?>">
                                <td class="text-center"><strong><?= $no++; ?></strong></td>
                                <td><?= $h['nik']; ?></td>
                                <td><?= $h['nama_lengkap']; ?></td>
                                <td class="text-center">
                                    <h3><?= number_format($h['total_skor'], 1); ?></h3>
                                </td>
                                <td class="text-center">
                                    <?php if($h['status_akhir'] == 'Sangat Layak'): ?>
                                        <span class="badge bg-success">SANGAT LAYAK (Prioritas)</span>
                                    <?php elseif($h['status_akhir'] == 'Layak'): ?>
                                        <span class="badge bg-warning text-dark">LAYAK</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">TIDAK LAYAK</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>