<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

require_once '../config/auth.php';
require_once '../config/koneksi.php';

/* ===========================
   FUNCTION WHERE
=========================== */

function buatWhere($conn){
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
        $cari = mysqli_real_escape_string($conn, $cari);

        $where .= " AND (
            bayar.id_bayar LIKE '%$cari%' OR
            jual.id_jual LIKE '%$cari%' OR
            siswa.nama_siswa LIKE '%$cari%' OR
            bayar.status_bayar LIKE '%$cari%' OR
            jual.grand_total LIKE '%$cari%' OR
            DATE_FORMAT(jual.tanggal_jual,'%d/%m/%Y') LIKE '%$cari%'
        )";
    }


    return $where;
}

/* ===========================
   EXPORT EXCEL
=========================== */

if(isset($_GET['export'])){

    $where = buatWhere($conn);

    $export = mysqli_query($conn,"
        SELECT
            bayar.id_bayar,
            bayar.id_jual,
            bayar.status_bayar,
            jual.tanggal_jual,
            jual.grand_total,
            siswa.nama_siswa
        FROM bayar
        LEFT JOIN jual ON bayar.id_jual = jual.id_jual
        LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
        $where
        ORDER BY bayar.id_bayar DESC
    ");

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Pembayaran_".date('dmY').".xls");

    echo "
    <h2>Laporan Pembayaran Koperasi Sekolah</h2>
    <table border='1'>
        <tr>
            <th>No</th>
            <th>ID Bayar</th>
            <th>ID Jual</th>
            <th>Tanggal</th>
            <th>Nama Pembeli</th>
            <th>Total Belanja</th>
            <th>Status</th>
        </tr>";

    $no = 1;

    while($row = mysqli_fetch_assoc($export)){
        echo "
        <tr>
            <td>".$no++."</td>
            <td>".$row['id_bayar']."</td>
            <td>".$row['id_jual']."</td>
            <td>".date('d/m/Y',strtotime($row['tanggal_jual']))."</td>
            <td>".$row['nama_siswa']."</td>
            <td>".$row['grand_total']."</td>
            <td>".$row['status_bayar']."</td>
        </tr>";
    }

    echo "</table>";
    exit;
}

$menu = "pembayaran";

$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$cari   = $_GET['cari'] ?? '';

$where = buatWhere($conn);

/* ===========================
   DATA PEMBAYARAN
=========================== */

$pembayaran = mysqli_query($conn,"
    SELECT 
        bayar.id_bayar,
        bayar.id_jual,
        bayar.status_bayar,
        jual.tanggal_jual,
        jual.grand_total,
        siswa.nama_siswa
    FROM bayar
    LEFT JOIN jual ON bayar.id_jual = jual.id_jual
    LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
    $where
    ORDER BY bayar.id_bayar DESC
");

/* ===========================
   TOTAL BERDASARKAN FILTER
=========================== */

$total = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COALESCE(SUM(jual.grand_total),0) AS total
    FROM bayar
    LEFT JOIN jual ON bayar.id_jual = jual.id_jual
    LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
    $where
"))['total'];

/* ===========================
   TOTAL HARIAN & BULANAN
=========================== */

$hari_ini  = date('Y-m-d');
$bulan_ini = date('Y-m');

$total_harian = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COALESCE(SUM(jual.grand_total),0) AS total
    FROM bayar
    LEFT JOIN jual ON bayar.id_jual = jual.id_jual
    WHERE jual.tanggal_jual = '$hari_ini'
"))['total'];

$total_bulanan = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COALESCE(SUM(jual.grand_total),0) AS total
    FROM bayar
    LEFT JOIN jual ON bayar.id_jual = jual.id_jual
    WHERE DATE_FORMAT(jual.tanggal_jual, '%Y-%m') = '$bulan_ini'
"))['total'];

$bulan = [
    1=>"Januari","Februari","Maret","April","Mei","Juni",
    "Juli","Agustus","September","Oktober","November","Desember"
];

$nama_bulan = $bulan[date('n')].' '.date('Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran - Koperasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/global.css?v=2000">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=2000">
    <link rel="stylesheet" href="../assets/css/pembayaran.css?v=2700">
</head>

<body>

<div class="app">

<?php include '../includes/sidebar.php'; ?>

<main class="main-content">

<header class="topbar">
    <div>
        <h1>Pembayaran</h1>
        <p>Laporan Pembayaran</p>
    </div>

    <div class="top-info">
        <div><?= $_SESSION['nama']; ?></div>
        <div><?= date('d/m/Y'); ?></div>
    </div>
</header>

<form method="GET" class="filter-area">

    <input type="date" name="dari" class="filter-input" value="<?= $dari; ?>">

    <input type="date" name="sampai" class="filter-input" value="<?= $sampai; ?>">

    <button type="submit" class="btn-filter">
        <i class="bi bi-funnel"></i>
        Cari Tanggal
    </button>

    <div class="search-box">
        <input
            type="text"
            name="cari"
            placeholder="Cari pembayaran..."
            value="<?= htmlspecialchars($cari); ?>">

        <button type="submit" class="search-btn">
            <i class="bi bi-search"></i>
        </button>
    </div>

</form>

<section class="summary-card">

    <div class="card-info">
        <p>Total Pembayaran</p>
        <h3>Rp <?= number_format($total,0,',','.'); ?></h3>
    </div>

    <div class="card-info">
        <p>Pembayaran Harian</p>
        <h3>Rp <?= number_format($total_harian,0,',','.'); ?></h3>
    </div>

    <div class="card-info">
        <p>Pembayaran <?= $nama_bulan; ?></p>
        <h3>Rp <?= number_format($total_bulanan,0,',','.'); ?></h3>
    </div>

</section>

<section class="table-wrap">

    <table class="table-pembayaran">
        <thead>
            <tr>
                <th>No.</th>
                <th>ID Bayar</th>
                <th>ID Jual</th>
                <th>Tanggal</th>
                <th>Nama Pembeli</th>
                <th>Total Belanja</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;

            if(mysqli_num_rows($pembayaran) == 0){
                echo "<tr><td colspan='7' class='text-center py-4'>Belum ada data pembayaran</td></tr>";
            }

            while($p = mysqli_fetch_assoc($pembayaran)){
            ?>
                <tr>
                    <td><?= $no++; ?>.</td>
                    <td><?= $p['id_bayar']; ?></td>
                    <td><?= $p['id_jual']; ?></td>
                    <td><?= date('d/m/Y', strtotime($p['tanggal_jual'])); ?></td>
                    <td><?= $p['nama_siswa'] ?? '-'; ?></td>
                    <td>Rp <?= number_format($p['grand_total'],0,',','.'); ?></td>
                    <td>
                        <span class="<?= ($p['status_bayar'] == 'Selesai' || $p['status_bayar'] == 'Lunas') ? 'status-lunas' : 'status-belum'; ?>">
                            <?= $p['status_bayar']; ?>
                        </span>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</section>

<div class="download-area">

    <a
        href="pembayaran.php?export=1&dari=<?= $dari; ?>&sampai=<?= $sampai; ?>&cari=<?= urlencode($cari); ?>"
        class="btn-download">

        <i class="bi bi-download"></i>
        Unduh Laporan Pembayaran

    </a>

</div>

</main>

</div>

</body>
</html>