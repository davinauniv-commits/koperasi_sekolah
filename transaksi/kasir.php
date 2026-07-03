<?php
require_once '../config/auth.php';
require_once '../config/koneksi.php';

$menu = "kasir";

$keyword = $_GET['cari'] ?? '';
$filter_kategori = $_GET['kategori'] ?? '';

$where = "WHERE 1=1";

if ($keyword != '') {
    $where .= " AND barang.nama_barang LIKE '%$keyword%'";
}

if ($filter_kategori != '') {
    $where .= " AND barang.id_kategori='$filter_kategori'";
}

$barang = mysqli_query($conn, "
    SELECT barang.*, kategori_barang.nama_kategori
    FROM barang
    LEFT JOIN kategori_barang
    ON barang.id_kategori = kategori_barang.id_kategori
    $where
    ORDER BY barang.id_barang DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Koperasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/global.css?v=2">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=2">
    <link rel="stylesheet" href="../assets/css/kasir.css?v=2">
</head>

<body>

<div class="app">

<?php include '../includes/sidebar.php'; ?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Kasir</h1>
            <p>Kasir Koperasi</p>
        </div>

        <div class="top-info">
            <div><?= $_SESSION['nama']; ?></div>
            <div><?= date('d/m/Y'); ?></div>
        </div>
    </header>

    <form method="GET" class="filter-area">

        <div class="search-box">
            <input type="text" name="cari" placeholder="Cari barang" value="<?= $keyword; ?>">
            <i class="bi bi-search"></i>
        </div>

        <div class="category-wrap">
            <select name="kategori" class="category-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>

                <?php
                $kategori = mysqli_query($conn, "SELECT * FROM kategori_barang");
                while($k = mysqli_fetch_assoc($kategori)){
                ?>
                    <option value="<?= $k['id_kategori']; ?>"
                        <?= ($filter_kategori == $k['id_kategori']) ? 'selected' : ''; ?>>
                        <?= $k['nama_kategori']; ?>
                    </option>
                <?php } ?>
            </select>

            <i class="bi bi-caret-down-fill"></i>
        </div>

    </form>

    <h2 class="section-title">Barang</h2>

    <section class="product-grid">

        <?php while($b = mysqli_fetch_assoc($barang)){ ?>

            <div class="product-card">

                <div class="product-image">
                    <?php
                    $file = "../assets/img/barang/".$b['id_barang'].".jpg";

                    if(file_exists($file)){
                    ?>
                        <img src="<?= $file; ?>" alt="Gambar Barang">
                    <?php } else { ?>
                        <span>Gambar</span>
                    <?php } ?>
                </div>

                <h3><?= $b['nama_barang']; ?></h3>

                <p class="kategori"><?= $b['nama_kategori']; ?></p>

                <p class="harga">
                    Rp <?= number_format($b['harga'],0,',','.'); ?>
                </p>

                <button type="button" class="btn-add">
                    <i class="bi bi-cart-plus"></i>
                    Tambah
                </button>

            </div>

        <?php } ?>

    </section>

</main>

</div>

</body>
</html>