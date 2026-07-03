<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

require_once 'config/koneksi.php';
include 'includes/header.php';

$barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS j FROM barang"))['j'];
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS j FROM siswa"))['j'];
$transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS j FROM jual"))['j'];
$pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(grand_total),0) AS total FROM jual"))['total'];
?>

<div class="container mt-4">

    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Kasir</h2>
        <p class="text-muted">
            Halo, <b><?= e($_SESSION['nama']); ?></b>. Selamat datang di Sistem Informasi Koperasi Sekolah.
        </p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h6 class="text-muted">Total Barang</h6>
                <h2 class="fw-bold"><?= $barang; ?></h2>
                <small>Data barang koperasi</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h6 class="text-muted">Total Siswa</h6>
                <h2 class="fw-bold"><?= $siswa; ?></h2>
                <small>Data siswa pembeli</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h6 class="text-muted">Total Transaksi</h6>
                <h2 class="fw-bold"><?= $transaksi; ?></h2>
                <small>Jumlah penjualan</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h6 class="text-muted">Pendapatan</h6>
                <h2 class="fw-bold"><?= rupiah($pendapatan); ?></h2>
                <small>Total pemasukan</small>
            </div>
        </div>

    </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h4 class="fw-bold mb-3">Menu Cepat</h4>

                <a href="master/kategori.php" class="btn btn-outline-primary w-100 mb-2">
                    1. Kategori Barang
                </a>

                <a href="master/barang.php" class="btn btn-outline-primary w-100 mb-2">
                    2. Data Barang
                </a>

                <a href="master/siswa.php" class="btn btn-outline-primary w-100 mb-2">
                    3. Data Siswa
                </a>

                <a href="transaksi/penjualan.php" class="btn btn-primary w-100 mb-2">
                    Mulai Transaksi
                </a>

                <a href="laporan/laporan_penjualan.php" class="btn btn-outline-dark w-100">
                    Lihat Laporan
                </a>
            </div>
        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>