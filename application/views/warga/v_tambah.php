<div class="row mt-3">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                Form Tambah Data Warga
            </div>
            <div class="card-body">
                
                <form action="<?= site_url('warga/tambah'); ?>" method="post">
                    
                    <div class="mb-3">
                        <label>NIK (Wajib Angka)</label>
                        <input type="number" name="nik" class="form-control" required>
                        <small class="text-danger"><?= form_error('nik'); ?></small>
                    </div>

                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                        <small class="text-danger"><?= form_error('nama'); ?></small>
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>RT / RW</label>
                            <input type="text" name="rt_rw" class="form-control" placeholder="Contoh: 01/02" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="<?= site_url('warga'); ?>" class="btn btn-secondary">Batal</a>
                
                </form>

            </div>
        </div>
    </div>
</div>