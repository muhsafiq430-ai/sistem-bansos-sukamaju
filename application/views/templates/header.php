<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sistem Bansos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css'); ?>" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('index.php/dashboard'); ?>">SISTEM BANSOS</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('index.php/dashboard'); ?>">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('index.php/warga'); ?>">Data Warga</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('index.php/kriteria'); ?>">Data Kriteria</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('index.php/scoring'); ?>">Hitung Ranking</a>
                    </li>

                    <li class="nav-item ms-3">
                        <a class="nav-link btn btn-danger btn-sm text-white px-3" href="<?= base_url('index.php/auth/logout'); ?>">
                            Logout
                        </a>
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container">