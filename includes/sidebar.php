<aside class="sidebar">
    <div>
        <div class="brand">
            <div class="logo-box">LOGO</div>
            <h2>KOPERASI<br>SEKOLAH</h2>
        </div>

        <nav class="menu">
            <a href="../transaksi/kasir.php" class="<?= ($menu == 'kasir') ? 'active' : '' ?>">
                <i class="bi bi-cart3"></i>
                <span>Kasir</span>
            </a>

            <a href="../transaksi/penjualan.php" class="<?= ($menu == 'transaksi') ? 'active' : '' ?>">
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

            <a href="../transaksi/pembayaran.php" class="<?= ($menu == 'pembayaran') ? 'active' : '' ?>">
                <i class="bi bi-credit-card"></i>
                <span>Pembayaran</span>
            </a>

            <a href="../laporan/laporan_penjualan.php" class="<?= ($menu == 'penjualan') ? 'active' : '' ?>">
                <i class="bi bi-bar-chart"></i>
                <span>Penjualan</span>
            </a>
        </nav>
    </div>

    <a href="../auth/logout.php" class="logout">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</aside>