<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

require_once '../config/auth.php';
require_once '../config/koneksi.php';

$menu = "penjualan";

$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$cari   = $_GET['cari'] ?? '';

$where = "WHERE 1=1";

if($dari != ''){
    $dari = mysqli_real_escape_string($conn, $dari);
    $where .= " AND jual.tanggal_jual >= '$dari'";
}

if($sampai != ''){
    $sampai = mysqli_real_escape_string($conn, $sampai);
    $where .= " AND jual.tanggal_jual <= '$sampai'";
}

if($cari != ''){
    $cari_safe = mysqli_real_escape_string($conn, $cari);

    $where .= " AND (
        jual.id_jual LIKE '%$cari_safe%' OR
        jual.tanggal_jual LIKE '%$cari_safe%' OR
        DATE_FORMAT(jual.tanggal_jual,'%d/%m/%Y') LIKE '%$cari_safe%' OR
        siswa.nama_siswa LIKE '%$cari_safe%' OR
        bayar.status_bayar LIKE '%$cari_safe%'
    )";
}

/* EXPORT */
if(isset($_GET['export'])){
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Penjualan_".date('dmY').".xls");

    $export = mysqli_query($conn,"
        SELECT 
            jual.id_jual,
            jual.tanggal_jual,
            jual.grand_total,
            siswa.nama_siswa,
            bayar.status_bayar,
            COALESCE(SUM(detail_jual.quantity_barang),0) AS total_item
        FROM jual
        LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
        LEFT JOIN bayar ON jual.id_jual = bayar.id_jual
        LEFT JOIN detail_jual ON jual.id_jual = detail_jual.id_jual
        $where
        GROUP BY jual.id_jual
        ORDER BY jual.id_jual DESC
    ");

    echo "<h2>Laporan Penjualan Koperasi Sekolah</h2>";
    echo "<table border='1'>
        <tr>
            <th>No</th>
            <th>ID Jual</th>
            <th>Tanggal</th>
            <th>Nama Pembeli</th>
            <th>Total Item</th>
            <th>Total Belanja</th>
            <th>Status</th>
        </tr>";

    $no = 1;
    while($e = mysqli_fetch_assoc($export)){
        echo "<tr>
            <td>".$no++."</td>
            <td>".$e['id_jual']."</td>
            <td>".date('d/m/Y', strtotime($e['tanggal_jual']))."</td>
            <td>".$e['nama_siswa']."</td>
            <td>".$e['total_item']."</td>
            <td>".$e['grand_total']."</td>
            <td>".$e['status_bayar']."</td>
        </tr>";
    }

    echo "</table>";
    exit;
}

/* EXPORT BARANG TERJUAL */
if(isset($_GET['export_barang'])){

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Rekap_Barang_Terjual_".date('dmY').".xls");

    $rekap_barang = mysqli_query($conn,"
        SELECT
            barang.id_barang,
            barang.nama_barang,
            kategori_barang.nama_kategori,
            barang.harga,
            COALESCE(SUM(detail_jual.quantity_barang),0) AS total_terjual,
            COALESCE(SUM(detail_jual.subtotal),0) AS total_pendapatan
        FROM detail_jual
        LEFT JOIN barang ON detail_jual.id_barang = barang.id_barang
        LEFT JOIN kategori_barang ON barang.id_kategori = kategori_barang.id_kategori
        LEFT JOIN jual ON detail_jual.id_jual = jual.id_jual
        LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
        LEFT JOIN bayar ON jual.id_jual = bayar.id_jual
        $where
        GROUP BY barang.id_barang
        ORDER BY total_terjual DESC
    ");

    echo "<h2>Rekap Barang Terjual</h2>";
    echo "<table border='1'>
        <tr>
            <th>No</th>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Total Terjual</th>
            <th>Total Pendapatan</th>
        </tr>";

    $no = 1;
    while($r = mysqli_fetch_assoc($rekap_barang)){
        echo "<tr>
            <td>".$no++."</td>
            <td>".$r['id_barang']."</td>
            <td>".$r['nama_barang']."</td>
            <td>".$r['nama_kategori']."</td>
            <td>".$r['harga']."</td>
            <td>".$r['total_terjual']."</td>
            <td>".$r['total_pendapatan']."</td>
        </tr>";
    }

    echo "</table>";
    exit;
}

/* DATA PENJUALAN */
$penjualan = mysqli_query($conn,"
    SELECT 
        jual.id_jual,
        jual.tanggal_jual,
        jual.grand_total,
        siswa.nama_siswa,
        bayar.status_bayar,
        COALESCE(SUM(detail_jual.quantity_barang),0) AS total_item
    FROM jual
    LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
    LEFT JOIN bayar ON jual.id_jual = bayar.id_jual
    LEFT JOIN detail_jual ON jual.id_jual = detail_jual.id_jual
    $where
    GROUP BY jual.id_jual
    ORDER BY jual.id_jual DESC
");

/* TOTAL BERDASARKAN FILTER */
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(DISTINCT jual.id_jual) AS total
    FROM jual
    LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
    LEFT JOIN bayar ON jual.id_jual = bayar.id_jual
    $where
"))['total'];

$total_penjualan = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COALESCE(SUM(jual.grand_total),0) AS total
    FROM jual
    LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
    LEFT JOIN bayar ON jual.id_jual = bayar.id_jual
    $where
"))['total'];

$total_barang = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COALESCE(SUM(detail_jual.quantity_barang),0) AS total
    FROM detail_jual
    LEFT JOIN jual ON detail_jual.id_jual = jual.id_jual
    LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
    LEFT JOIN bayar ON jual.id_jual = bayar.id_jual
    $where
"))['total'];

/* TOTAL BULAN INI */
$bulan_ini = date('Y-m');

$transaksi_bulanan = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS total
    FROM jual
    WHERE DATE_FORMAT(tanggal_jual,'%Y-%m') = '$bulan_ini'
"))['total'];

$penjualan_bulanan = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COALESCE(SUM(grand_total),0) AS total
    FROM jual
    WHERE DATE_FORMAT(tanggal_jual,'%Y-%m') = '$bulan_ini'
"))['total'];

$barang_bulanan = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COALESCE(SUM(detail_jual.quantity_barang),0) AS total
    FROM detail_jual
    LEFT JOIN jual ON detail_jual.id_jual = jual.id_jual
    WHERE DATE_FORMAT(jual.tanggal_jual,'%Y-%m') = '$bulan_ini'
"))['total'];


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penjualan - Koperasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/global.css?v=77000">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=77000">
    <link rel="stylesheet" href="../assets/css/penjualan.css?v=7700">
</head>

<body>

<div class="app">

<?php include '../includes/sidebar.php'; ?>

<main class="main-content">

<header class="topbar">
    <div>
        <h1>Penjualan</h1>
        <p>Laporan Penjualan</p>
    </div>

    <div class="top-info">
        <div><?= $_SESSION['nama']; ?></div>
        <div><?= date('d/m/Y'); ?></div>
    </div>
</header>

<form method="GET" class="filter-area">

    <input type="date" name="dari" value="<?= $dari; ?>" class="filter-input">

    <input type="date" name="sampai" value="<?= $sampai; ?>" class="filter-input">

        <button type="submit" class="btn-filter">
        <i class="bi bi-funnel"></i>
        Cari Tanggal
    </button>

    <div class="search-box">
        <input type="text" name="cari" placeholder="Cari transaksi/pembeli/tanggal" value="<?= htmlspecialchars($cari); ?>">

        <button type="submit" class="search-btn">
            <i class="bi bi-search"></i>
        </button>
    </div>



</form>

<section class="summary-card">

    <div class="card-info">
        <p>Transaksi Bulan Ini</p>
        <h3><?= $transaksi_bulanan; ?></h3>
    </div>

    <div class="card-info">
        <p>Penjualan Bulan Ini</p>
        <h3>Rp <?= number_format($penjualan_bulanan,0,',','.'); ?></h3>
    </div>

    <div class="card-info">
        <p>Barang Terjual Bulan Ini</p>
        <h3><?= $barang_bulanan; ?></h3>
    </div>

</section>

<section class="table-wrap">

<table class="table-penjualan">
    <thead>
        <tr>
            <th>No.</th>
            <th>ID Jual</th>
            <th>Tanggal</th>
            <th>Nama Pembeli</th>
            <th>Total Item</th>
            <th>Total Belanja</th>
            <th>Status</th>
            <th>Detail</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $no = 1;
        $modal_detail = "";

        if(mysqli_num_rows($penjualan) == 0){
            echo "<tr><td colspan='8' class='text-center py-4'>Belum ada data penjualan</td></tr>";
        }

        while($p = mysqli_fetch_assoc($penjualan)){
            $id_jual = $p['id_jual'];
        ?>
        <tr>
            <td><?= $no++; ?>.</td>
            <td><?= $p['id_jual']; ?></td>
            <td><?= date('d/m/Y', strtotime($p['tanggal_jual'])); ?></td>
            <td><?= $p['nama_siswa'] ?? '-'; ?></td>
            <td><?= $p['total_item']; ?></td>
            <td>Rp <?= number_format($p['grand_total'],0,',','.'); ?></td>
            <td>
                <span class="<?= ($p['status_bayar'] == 'Selesai' || $p['status_bayar'] == 'Lunas') ? 'status-selesai' : 'status-proses'; ?>">
                    <?= $p['status_bayar']; ?>
                </span>
            </td>
            <td>
                <button type="button" class="btn-detail" data-bs-toggle="modal" data-bs-target="#detail<?= $id_jual; ?>">
                    <i class="bi bi-receipt"></i>
                </button>
            </td>
        </tr>

        <?php
        $detail = mysqli_query($conn,"
            SELECT detail_jual.*, barang.nama_barang
            FROM detail_jual
            LEFT JOIN barang ON detail_jual.id_barang = barang.id_barang
            WHERE detail_jual.id_jual='$id_jual'
        ");

        ob_start();
        ?>

        <div class="modal fade" id="detail<?= $id_jual; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Detail Penjualan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="detail-info">
                            <p><b>ID Jual:</b> <?= $p['id_jual']; ?></p>
                            <p><b>Nama Pembeli:</b> <?= $p['nama_siswa']; ?></p>
                            <p><b>Tanggal:</b> <?= date('d/m/Y', strtotime($p['tanggal_jual'])); ?></p>
                            <p><b>Status:</b> <?= $p['status_bayar']; ?></p>
                        </div>

                        <h5 class="mb-3">Barang yang Dibeli</h5>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Qty</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php while($d = mysqli_fetch_assoc($detail)){ ?>
                                <tr>
                                    <td><?= $d['nama_barang']; ?></td>
                                    <td><?= $d['quantity_barang']; ?></td>
                                    <td>Rp <?= number_format($d['harga_satuan'],0,',','.'); ?></td>
                                    <td>Rp <?= number_format($d['subtotal'],0,',','.'); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <h4 class="text-end">
                            Total: Rp <?= number_format($p['grand_total'],0,',','.'); ?>
                        </h4>

                    </div>

                </div>
            </div>
        </div>

        <?php
        $modal_detail .= ob_get_clean();
        ?>

        <?php } ?>
    </tbody>
</table>

</section>

<div class="download-area">

    <a href="penjualan.php?export=1&dari=<?= $dari; ?>&sampai=<?= $sampai; ?>&cari=<?= urlencode($cari); ?>" class="btn-download">
        <i class="bi bi-download"></i>
        Unduh Laporan Penjualan
    </a>

    <a href="penjualan.php?export_barang=1&dari=<?= $dari; ?>&sampai=<?= $sampai; ?>&cari=<?= urlencode($cari); ?>" class="btn-download">
        <i class="bi bi-box-seam"></i>
        Unduh Barang Terjual
    </a>

</div>

</main>

</div>

<?= $modal_detail; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>