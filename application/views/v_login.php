<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login Administrator - Sistem Bansos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Background Gradasi Biru Keren */
            background: linear-gradient(135deg, #004e92 0%, #000428 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .card-header {
            background: #fff;
            padding: 30px 20px 10px;
            border-bottom: none;
            text-align: center;
        }
        .logo-icon {
            font-size: 50px;
            color: #004e92;
            margin-bottom: 10px;
        }
        .card-body {
            background: #fff;
            padding: 30px;
        }
        .form-control {
            border-radius: 30px;
            padding: 12px 20px;
            background-color: #f4f6f9;
            border: 1px solid #eee;
            margin-bottom: 20px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #004e92;
            background-color: #fff;
        }
        .btn-login {
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(to right, #004e92, #000428);
            border: none;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 78, 146, 0.4);
        }
    </style>
</head>
<body>

    <div class="card card-login">
        <div class="card-header">
            <div class="logo-icon">🏛️</div>
            <h4 class="fw-bold text-dark">SISTEM BANSOS</h4>
            <p class="text-muted small">Login Perangkat Desa</p>
        </div>
        <div class="card-body">
            
            <?= $this->session->flashdata('message'); ?>

            <form action="<?= base_url('index.php/auth'); ?>" method="post">
                <div class="form-group">
                    <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-login mt-2">MASUK SEKARANG</button>
            </form>
            
            <div class="text-center mt-4">
                <small class="text-muted">&copy; 2026 Desa Sukamaju</small>
            </div>
        </div>
    </div>

</body>
</html>