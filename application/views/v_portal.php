<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cek Bansos Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Style Khusus Portal (Senada dengan tema Admin) */
        body {
            font-family: 'Poppins', sans-serif;
            /* Gradasi Biru Modern yang sama dengan Navbar Admin */
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
        }
        .hero-title {
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
            font-weight: 700;
            margin-bottom: 40px;
        }
        .card-portal {
            border: none;
            border-radius: 20px; /* Lebih tumpul */
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); /* Bayangan lebih dramatis */
            background-color: #fff;
            color: #333; /* Teks dalam card kembali gelap */
            padding: 40px;
        }
        .form-control-lg {
            border-radius: 12px;
            padding: 15px;
            border: 2px solid #eee;
            background-color: #f9f9f9;
        }
        .form-control-lg:focus {
            box-shadow: none;
            border-color: #3498db;
        }
        .btn-cek {
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 700;
            background: linear-gradient(to right, #3498db, #2980b9);
            border: none;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
            transition: all 0.3s;
        }
        .btn-cek:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.6);
        }
        .btn-login-admin {
            position: absolute;
            top: 30px;
            right: 30px;
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <a href="<?= base_url('index.php/auth'); ?>" class="btn btn-light btn-login-admin">
        🔒 Login Perangkat Desa
    </a>

    <div class="container text-center">
        
        <h1 class="display-5 hero-title">TRANSPARANSI BANSOS<br>DESA SUKAMAJU</h1>

        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card card-portal">
                    <h3 class="mb-3 fw-bold" style="color: #3498db;">Cek Status Penerima</h3>
                    <p class="text-muted mb-4">Masukkan NIK KTP Anda untuk melihat hasil seleksi.</p>
                    
                    <form action="<?= site_url('portal/cek_nik'); ?>" method="post">
                        <div class="mb-4">
                            <input type="text" name="nik" class="form-control form-control-lg text-center" placeholder="Ketik 16 Digit NIK di sini..." required maxlength="16">
                        </div>
                        <button class="btn btn-primary btn-lg w-100 btn-cek" type="submit">🔍 CEK SEKARANG</button>
                    </form>

                    <?php if(isset($pesan)): ?>
                        <div class="mt-5 text-start">
                            <?php if($pesan == 'ditemukan'): ?>
                                <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: none;">
                                    <h5 class="fw-bold mb-3">✅ Data Ditemukan!</h5>
                                    <p class="mb-2">Nama: <strong><?= $warga['nama_lengkap']; ?></strong></p>
                                    <p class="mb-3">Alamat: <?= $warga['alamat']; ?></p>
                                    
                                    <div class="p-3 rounded text-center" style="background: #fff;">
                                        <span class="d-block text-muted mb-1">Status Akhir:</span>
                                        <?php if($hasil['status_akhir'] == 'Sangat Layak'): ?>
                                            <h3 class="fw-bold text-success m-0">DITERIMA (Sangat Layak)</h3>
                                        <?php elseif($hasil['status_akhir'] == 'Layak'): ?>
                                            <h3 class="fw-bold text-warning m-0">DIPERTIMBANGKAN (Layak)</h3>
                                        <?php else: ?>
                                            <h3 class="fw-bold text-danger m-0">MOHON MAAF, TIDAK DITERIMA</h3>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            
                            <?php elseif($pesan == 'belum_dinilai'): ?>
                                <div class="alert alert-warning">
                                    <strong>⏳ Data Ditemukan, tapi belum diproses.</strong><br>
                                    Silakan hubungi petugas desa untuk informasi lebih lanjut.
                                </div>
                            
                            <?php else: ?>
                                <div class="alert alert-danger">
                                    <strong>❌ NIK Tidak Ditemukan!</strong><br>
                                    Anda belum terdaftar dalam sistem pendataan saat ini.
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <div class="mt-5 text-white-50">
            <small>&copy; 2026 Pemerintah Desa Sukamaju. All rights reserved.</small>
        </div>
    </div>

</body>
</html>