<?php if (session_status() === PHP_SESSION_NONE) session_start(); require_once __DIR__.'/../config/functions.php'; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Koperasi Sekolah</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="/koperasi_sekolah_lengkap/assets/style.css"></head>
<body><nav class="navbar navbar-expand-lg navbar-dark bg-primary"><div class="container-fluid"><a class="navbar-brand fw-bold" href="/koperasi_sekolah_lengkap/index.php">Koperasi Sekolah</a><div class="navbar-nav">
<a class="nav-link" href="/koperasi_sekolah_lengkap/index.php">Dashboard</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/master/kategori.php">1. Kategori</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/master/barang.php">2. Barang</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/master/siswa.php">3. Siswa</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/master/petugas.php">4. Petugas</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/transaksi/penjualan.php">5. Penjualan</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/transaksi/pembayaran.php">6. Pembayaran</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/laporan/laporan_penjualan.php">7. Laporan</a>
<a class="nav-link" href="/koperasi_sekolah_lengkap/auth/logout.php">Logout</a>
</div></div></nav><main class="container my-4">
