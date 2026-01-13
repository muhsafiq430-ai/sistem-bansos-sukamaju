<div class="row mt-3">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <strong>Form Input Kriteria Ekonomi</strong>
            </div>
            <div class="card-body">
                
                <form action="<?= site_url('kriteria/tambah'); ?>" method="post">
                    
                    <div class="mb-3">
                        <label>Pilih Warga</label>
                        <select name="id_warga" class="form-control" required>
                            <option value="">-- Pilih Nama Warga --</option>
                            <?php foreach($warga_list as $w): ?>
                                <option value="<?= $w['id_warga']; ?>">
                                    <?= $w['nik']; ?> - <?= $w['nama_lengkap']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Hanya warga yang belum dinilai yang bisa dipilih.</small>
                    </div>

                    <div class="mb-3">
                        <label>Penghasilan per Bulan (Rp)</label>
                        <input type="number" name="penghasilan" class="form-control" placeholder="Contoh: 500000" required>
                    </div>

                    <div class="mb-3">
                        <label>Jumlah Tanggungan (Orang)</label>
                        <input type="number" name="jumlah_tanggungan" class="form-control" placeholder="Contoh: 3" required>
                    </div>

                    <div class="mb-3">
                        <label>Luas Lantai Rumah (m²)</label>
                        <input type="number" name="luas_lantai" class="form-control" placeholder="Contoh: 36" required>
                    </div>

                    <div class="mb-3">
                        <label>Jenis Dinding</label>
                        <select name="jenis_dinding" class="form-control" required>
                            <option value="Tembok">Tembok (Bagus)</option>
                            <option value="Kayu">Kayu / Papan (Sedang)</option>
                            <option value="Bambu">Bambu / Rumbia (Buruk)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Daya Listrik (Watt)</label>
                        <select name="listrik_watt" class="form-control" required>
                            <option value="450">450 Watt</option>
                            <option value="900">900 Watt</option>
                            <option value="1300">1300 Watt</option>
                            <option value="2200">2200 Watt ke atas</option>
                        </select>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-success w-100">Simpan Data Kriteria</button>
                    <a href="<?= site_url('kriteria'); ?>" class="btn btn-secondary w-100 mt-2">Batal</a>
                
                </form>

            </div>
        </div>
    </div>
</div>