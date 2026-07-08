<?php
require_once '../config/auth.php';
require_once '../config/koneksi.php';

$menu = "barang";

/* AJAX TAMBAH KATEGORI */
if (isset($_POST['ajax_tambah_kategori'])) {
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "
        INSERT INTO kategori_barang (nama_kategori)
        VALUES ('$nama')
    ");

    $id = mysqli_insert_id($conn);

    echo json_encode([
        "status" => "success",
        "id" => $id,
        "nama" => $nama
    ]);
    exit;
}

/* AJAX HAPUS KATEGORI */
if (isset($_POST['ajax_hapus_kategori'])) {
    $id = $_POST['id_kategori'];

    mysqli_query($conn, "
        DELETE FROM kategori_barang
        WHERE id_kategori='$id'
    ");

    echo json_encode([
        "status" => "success",
        "id" => $id
    ]);
    exit;
}

/* TAMBAH BARANG */
if (isset($_POST['simpan_barang'])) {
    $nama     = $_POST['nama_barang'];
    $harga    = $_POST['harga'];
    $satuan   = $_POST['satuan'];
    $kategori = $_POST['id_kategori'];

    mysqli_query($conn, "
        INSERT INTO barang (nama_barang, harga, satuan, id_kategori)
        VALUES ('$nama', '$harga', '$satuan', '$kategori')
    ");

    $id = mysqli_insert_id($conn);
    $folder = "../assets/img/barang/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (!empty($_FILES['gambar']['name'])) {
        move_uploaded_file($_FILES['gambar']['tmp_name'], $folder . $id . ".jpg");
    }

    header("Location: barang.php");
    exit;
}

/* EDIT BARANG */
if (isset($_POST['update_barang'])) {
    $id       = $_POST['id_barang'];
    $nama     = $_POST['nama_barang'];
    $harga    = $_POST['harga'];
    $satuan   = $_POST['satuan'];
    $kategori = $_POST['id_kategori'];

    mysqli_query($conn, "
        UPDATE barang SET
        nama_barang='$nama',
        harga='$harga',
        satuan='$satuan',
        id_kategori='$kategori'
        WHERE id_barang='$id'
    ");

    $folder = "../assets/img/barang/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (!empty($_FILES['gambar']['name'])) {
        move_uploaded_file($_FILES['gambar']['tmp_name'], $folder . $id . ".jpg");
    }

    header("Location: barang.php");
    exit;
}

/* HAPUS BARANG */
if (isset($_POST['hapus_barang'])) {
    $id = $_POST['id_barang'];

    mysqli_query($conn, "
        DELETE FROM barang
        WHERE id_barang='$id'
    ");

    $gambar = "../assets/img/barang/" . $id . ".jpg";

    if (file_exists($gambar)) {
        unlink($gambar);
    }

    header("Location: barang.php");
    exit;
}

/* FILTER */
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
    <title>Barang - Koperasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/global.css?v=13000">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=13000">
    <link rel="stylesheet" href="../assets/css/barang.css?v=30000">
</head>

<body>

<div class="app">

    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Barang</h1>
                <p>Pengelolaan Barang</p>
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
                    $kategori_filter = mysqli_query($conn, "SELECT * FROM kategori_barang ORDER BY nama_kategori ASC");
                    while ($kf = mysqli_fetch_assoc($kategori_filter)) {
                    ?>
                        <option value="<?= $kf['id_kategori']; ?>"
                            <?= ($filter_kategori == $kf['id_kategori']) ? 'selected' : ''; ?>>
                            <?= $kf['nama_kategori']; ?>
                        </option>
                    <?php } ?>
                </select>
                <i class="bi bi-caret-down-fill"></i>
            </div>

<button type="button" class="btn-kategori" data-bs-toggle="modal" data-bs-target="#modalKategori">
    <i class="bi bi-tags"></i>
    Kategori
</button>

            <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalBarang">
                <i class="bi bi-plus-lg"></i>
                Tambah Barang
            </button>

        </form>

        <section class="product-grid">

            <?php while ($b = mysqli_fetch_assoc($barang)) { ?>

                <div class="product-card">

                    <div class="product-image">
                        <?php
                        $file = "../assets/img/barang/" . $b['id_barang'] . ".jpg";

                        if (file_exists($file)) {
                        ?>
                            <img src="<?= $file; ?>">
                        <?php } else { ?>
                            <img src="../assets/img/default.png">
                        <?php } ?>
                    </div>

                    <h3><?= $b['nama_barang']; ?></h3>

                    <p class="kategori"><?= $b['nama_kategori']; ?></p>

                    <p class="harga">
                        Rp <?= number_format($b['harga'], 0, ',', '.'); ?>
                    </p>

                    <button type="button"
                        class="btn-edit"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit<?= $b['id_barang']; ?>">
                        <i class="bi bi-pencil-square"></i>
                        Edit Barang
                    </button>

                </div>

                <!-- MODAL EDIT BARANG -->
                <div class="modal fade" id="modalEdit<?= $b['id_barang']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">

                            <form method="POST" enctype="multipart/form-data">

                                <input type="hidden" name="id_barang" value="<?= $b['id_barang']; ?>">

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Barang</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label>Nama Barang</label>
                                        <input type="text" name="nama_barang" class="form-control"
                                            value="<?= $b['nama_barang']; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label>Harga</label>
                                        <input type="number" name="harga" class="form-control"
                                            value="<?= $b['harga']; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label>Satuan</label>
                                        <input type="text" name="satuan" class="form-control"
                                            value="<?= $b['satuan']; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label>Kategori</label>
                                        <select name="id_kategori" class="form-select" required>
                                            <option value="">Pilih Kategori</option>

                                            <?php
                                            $kat_edit = mysqli_query($conn, "SELECT * FROM kategori_barang");
                                            while ($ke = mysqli_fetch_assoc($kat_edit)) {
                                            ?>
                                                <option value="<?= $ke['id_kategori']; ?>"
                                                    <?= ($b['id_kategori'] == $ke['id_kategori']) ? 'selected' : ''; ?>>
                                                    <?= $ke['nama_kategori']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label>Ganti Gambar</label>
                                        <input type="file" name="gambar" class="form-control" accept="image/*">
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit" name="hapus_barang" class="btn btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                        Hapus Barang
                                    </button>

                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <button type="submit" name="update_barang" class="btn btn-primary">
                                        Simpan Perubahan
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

            <?php } ?>

        </section>

    </main>

</div>

<!-- MODAL TAMBAH BARANG -->
<div class="modal fade" id="modalBarang" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <form method="POST" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="pcs / botol / bungkus" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>

                        <select name="id_kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>

                            <?php
                            $kat_tambah = mysqli_query($conn, "SELECT * FROM kategori_barang");
                            while ($kt = mysqli_fetch_assoc($kat_tambah)) {
                            ?>
                                <option value="<?= $kt['id_kategori']; ?>">
                                    <?= $kt['nama_kategori']; ?>
                                </option>
                            <?php } ?>
                        </select>

                        <button type="button"
                            class="btn btn-primary mt-2"
                            onclick="document.getElementById('boxKategoriTambah').classList.toggle('d-none')">
                            + Tambah / Hapus Kategori
                        </button>
                    </div>

                    <div id="boxKategoriTambah" class="d-none mb-3">

                        <div class="d-flex gap-2 mb-3">
                            <input type="text" id="namaKategoriBaruBarang" class="form-control" placeholder="Nama kategori baru">

                            <button type="button" class="btn btn-primary" onclick="tambahKategori('barang')">
                                Simpan
                            </button>
                        </div>

                        <div id="listKategoriTambah">
                            <?php
                            $kat_list = mysqli_query($conn, "SELECT * FROM kategori_barang");
                            while ($kl = mysqli_fetch_assoc($kat_list)) {
                            ?>
                                <div id="kategoriItem<?= $kl['id_kategori']; ?>"
                                    class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">

                                    <span><?= $kl['nama_kategori']; ?></span>

                                    <button type="button" class="btn btn-danger btn-sm"
                                        onclick="hapusKategori(<?= $kl['id_kategori']; ?>)">
                                        Hapus
                                    </button>

                                </div>
                            <?php } ?>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" name="simpan_barang" class="btn btn-primary">
                        Simpan Barang
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- MODAL KELOLA KATEGORI -->
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Kelola Kategori Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="d-flex gap-2 mb-3">
                    <input type="text" id="namaKategoriBaruModal" class="form-control" placeholder="Masukkan kategori baru">

                    <button type="button" class="btn btn-primary" onclick="tambahKategori('modal')">
                        Simpan
                    </button>
                </div>

                <div id="listKategoriTambah">
                    <?php
                    $kat_list = mysqli_query($conn, "SELECT * FROM kategori_barang ORDER BY nama_kategori ASC");
                    while ($kl = mysqli_fetch_assoc($kat_list)) {
                    ?>
                        <div id="kategoriItem<?= $kl['id_kategori']; ?>"
                            class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">

                            <span><?= $kl['nama_kategori']; ?></span>

                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="hapusKategori(<?= $kl['id_kategori']; ?>)">
                                Hapus
                            </button>

                        </div>
                    <?php } ?>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function tambahKategori(sumber) {
    let input;

    if (sumber === 'barang') {
        input = document.getElementById('namaKategoriBaruBarang');
    } else {
        input = document.getElementById('namaKategoriBaruModal');
    }

    let nama = input.value.trim();

    if (nama === '') {
        alert('Nama kategori tidak boleh kosong');
        return;
    }

    let formData = new FormData();
    formData.append('ajax_tambah_kategori', '1');
    formData.append('nama_kategori', nama);

    fetch('barang.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {

            let selectTambah = document.querySelector('#modalBarang select[name="id_kategori"]');

            if (selectTambah) {
                let option = document.createElement('option');
                option.value = data.id;
                option.text = data.nama;
                option.selected = true;
                selectTambah.appendChild(option);
            }

            let selectFilter = document.querySelector('.category-select');

            if (selectFilter) {
                let optionFilter = document.createElement('option');
                optionFilter.value = data.id;
                optionFilter.text = data.nama;
                selectFilter.appendChild(optionFilter);
            }

            let list = document.getElementById('listKategoriTambah');

            if (list) {
                let item = document.createElement('div');
                item.id = 'kategoriItem' + data.id;
                item.className = 'd-flex justify-content-between align-items-center border rounded p-2 mb-2';

                item.innerHTML = `
                    <span>${data.nama}</span>
                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusKategori(${data.id})">
                        Hapus
                    </button>
                `;

                list.appendChild(item);
            }

            input.value = '';
            alert('Kategori berhasil ditambahkan');
        }
    });
}

function hapusKategori(id) {
    if (!confirm('Yakin ingin menghapus kategori ini?')) {
        return;
    }

    let formData = new FormData();
    formData.append('ajax_hapus_kategori', '1');
    formData.append('id_kategori', id);

    fetch('barang.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {

            let item = document.getElementById('kategoriItem' + id);
            if (item) {
                item.remove();
            }

            let optionTambah = document.querySelector('#modalBarang select[name="id_kategori"] option[value="' + id + '"]');
            if (optionTambah) {
                optionTambah.remove();
            }

            alert('Kategori berhasil dihapus');
        }
    });
}
</script>

</body>
</html>