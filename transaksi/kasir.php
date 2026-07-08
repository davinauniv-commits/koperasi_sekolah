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

    <link rel="stylesheet" href="../assets/css/global.css?v=9999">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=7000">
    <link rel="stylesheet" href="../assets/css/kasir.css?v=7000">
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

<div class="filter-area">

    <form method="GET" class="search-form">

        <div class="search-box">

            <input
                type="text"
                name="cari"
                placeholder="Cari barang"
                value="<?= htmlspecialchars($keyword) ?>">

            <button type="submit" class="search-btn">
                <i class="bi bi-search"></i>
            </button>

        </div>

        <div class="category-wrap">
            <select
                name="kategori"
                class="category-select"
                onchange="this.form.submit()">

                <option value="">Semua Kategori</option>

                <?php
                $kategori = mysqli_query($conn,"SELECT * FROM kategori_barang");
                while($k = mysqli_fetch_assoc($kategori)){
                ?>

                <option
                    value="<?= $k['id_kategori']; ?>"
                    <?= ($filter_kategori == $k['id_kategori']) ? 'selected' : ''; ?>>
                    <?= $k['nama_kategori']; ?>
                </option>

                <?php } ?>

            </select>

            <i class="bi bi-caret-down-fill"></i>
        </div>

    </form>

    <form id="formCheckout"
          method="POST"
          action="../transaksi/transaksi.php">

        <input
            type="hidden"
            name="keranjang_json"
            id="keranjang_json">

        <button type="submit" class="btn-checkout">
            <i class="bi bi-credit-card"></i>
            Lanjut Pembayaran
        </button>

    </form>

</div>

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

                <div id="aksi<?= $b['id_barang']; ?>">
                <button
                    type="button"
                    class="btn-add"
                    onclick="tambahBarang(<?= $b['id_barang']; ?>)">

                    <i class="bi bi-cart-plus"></i>
                    Tambah
                </button>
                </div>

            </div>

        <?php } ?>

    </section>

</main>

</div>

<script>
let keranjang = {};

function tambahBarang(id){
    keranjang[id] = 1;
    renderJumlah(id);
}

function tambah(id){
    keranjang[id]++;
    renderJumlah(id);
}

function kurang(id){
    keranjang[id]--;

    if(keranjang[id] <= 0){
        delete keranjang[id];

        document.getElementById("aksi"+id).innerHTML = `
            <button type="button" class="btn-add" onclick="tambahBarang(${id})">
                <i class="bi bi-cart-plus"></i>
                Tambah
            </button>
        `;

        return;
    }

    renderJumlah(id);
}

function renderJumlah(id){
    document.getElementById("aksi"+id).innerHTML = `
        <div class="qty-box">
            <button type="button" onclick="kurang(${id})">-</button>
            <span>${keranjang[id]}</span>
            <button type="button" onclick="tambah(${id})">+</button>
        </div>
    `;
}

document.getElementById('formCheckout').addEventListener('submit', function(e){
    if(Object.keys(keranjang).length === 0){
        e.preventDefault();
        alert('Pilih barang terlebih dahulu!');
        return;
    }

    document.getElementById('keranjang_json').value = JSON.stringify(keranjang);
});
</script>

</body>
</html>