<style>
    /* Efek saat mouse diarahkan ke kotak shortcut */
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        border-color: #3498db !important;
    }
    /* Ikon latar belakang di kartu statistik */
    .stat-icon {
        font-size: 3rem;
        opacity: 0.3;
        position: absolute;
        right: 20px;
        top: 20px;
    }
    .card-stat {
        overflow: hidden; /* Supaya ikon tidak keluar kotak */
        position: relative;
        border: none;
        border-radius: 15px;
    }
</style>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #ffffff 0%, #e3f2fd 100%); border-radius: 15px;">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="me-4 d-none d-md-block">
                    <span style="font-size: 4rem;">👋</span>
                </div>
                <div>
                    <h2 class="fw-bold text-primary mb-1">Halo, <?= ucfirst($nama); ?>!</h2>
                    <p class="text-muted mb-0">
                        Selamat datang di <strong>Sistem Pendukung Keputusan Bansos</strong>. 
                        Anda login sebagai <strong><?= $level; ?></strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    
    <div class="col-md-3">
        <div class="card card-stat bg-primary text-white shadow mb-3">
            <div class="card-body">
                <div class="stat-icon">👥</div>
                <h6 class="text-white-50 small text-uppercase mb-1">Total Warga</h6>
                <h2 class="fw-bold mb-0"><?= $total_warga; ?></h2>
                <small class="text-white-50">Data terdaftar</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat bg-warning text-white shadow mb-3">
            <div class="card-body">
                <div class="stat-icon">⚖️</div>
                <h6 class="text-white-50 small text-uppercase mb-1">Sudah Dihitung</h6>
                <h2 class="fw-bold mb-0"><?= $sudah_dinilai; ?></h2>
                <small class="text-white-50">Data masuk ranking</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat bg-success text-white shadow mb-3">
            <div class="card-body">
                <div class="stat-icon">✅</div>
                <h6 class="text-white-50 small text-uppercase mb-1">Potensi Penerima</h6>
                <h2 class="fw-bold mb-0"><?= $penerima_layak; ?></h2>
                <small class="text-white-50">Status Sangat Layak</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat bg-info text-white shadow mb-3">
            <div class="card-body">
                <div class="stat-icon">📊</div>
                <h6 class="text-white-50 small text-uppercase mb-1">Kriteria Penilaian</h6>
                <h2 class="fw-bold mb-0"><?= $total_kriteria; ?></h2>
                <small class="text-white-50">Parameter aktif</small>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold text-dark mb-3 ps-2 border-start border-4 border-primary">🚀 Akses Cepat</h5>

<div class="row">
    <div class="col-md-4">
        <a href="<?= base_url('index.php/warga'); ?>" class="text-decoration-none">
            <div class="card shadow-sm border p-3 hover-card mb-3 bg-white" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        📝
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Input Data Warga</h6>
                        <small class="text-muted">Tambah atau update data penduduk</small>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="<?= base_url('index.php/scoring'); ?>" class="text-decoration-none">
            <div class="card shadow-sm border p-3 hover-card mb-3 bg-white" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        🧮
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Hitung SPK</h6>
                        <small class="text-muted">Proses algoritma Smart Scoring</small>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="<?= base_url('index.php/laporan'); ?>" target="_blank" class="text-decoration-none">
            <div class="card shadow-sm border p-3 hover-card mb-3 bg-white" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        🖨️
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Cetak Laporan</h6>
                        <small class="text-muted">Download hasil dalam format PDF</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>