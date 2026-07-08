<link rel="stylesheet" href="../assets/css/sidebar.css?v=12999">

<aside class="sidebar">
    <div>
        <div class="brand">
            <img src="../assets/img/logo/logo.png" alt="Logo">
            <h2>KOPERASI<br>SEKOLAH</h2>
        </div>

        <nav class="menu">
            <a href="../transaksi/kasir.php" class="<?= ($menu == 'kasir') ? 'active' : '' ?>">
                <i class="bi bi-cart3"></i>
                <span>Kasir</span>
            </a>

           <a href="../transaksi/transaksi.php" class="<?= ($menu == 'transaksi') ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i>
                <span>Transaksi</span>
            </a>

            <a href="../master/barang.php" class="<?= ($menu == 'barang') ? 'active' : '' ?>">
                <i class="bi bi-box-seam"></i>
                <span>Barang</span>
            </a>

            <a href="../master/siswa.php" class="<?= ($menu == 'siswa') ? 'active' : '' ?>">
                <i class="bi bi-people"></i>
                <span>Siswa</span>
            </a>

            <a href="../master/petugas.php" class="<?= ($menu == 'petugas') ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i>
                <span>Petugas</span>
            </a>

            <a href="../transaksi/pembayaran.php" class="<?= ($menu == 'pembayaran') ? 'active' : '' ?>">
                <i class="bi bi-credit-card"></i>
                <span>Pembayaran</span>
            </a>

            <a href="../transaksi/penjualan.php" class="<?= ($menu == 'penjualan') ? 'active' : '' ?>">
                <i class="bi bi-graph-up"></i>
                <span>Penjualan</span>
            </a>

             <a href="../auth/logout.php" class="<?= ($menu == 'logout') ? 'active' : '' ?>">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>

        </nav>
    </div>
</aside>