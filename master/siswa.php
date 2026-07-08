<?php
require_once '../config/auth.php';
require_once '../config/koneksi.php';

$menu = "siswa";

if(isset($_POST['simpan_siswa'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $angkatan = $_POST['angkatan'];

    mysqli_query($conn,"
        INSERT INTO siswa (nama_siswa, angkatan)
        VALUES ('$nama', '$angkatan')
    ");

    header("Location: siswa.php");
    exit;
}

if(isset($_POST['update_siswa'])){
    $id = $_POST['id_siswa'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $angkatan = $_POST['angkatan'];

    mysqli_query($conn,"
        UPDATE siswa SET 
        nama_siswa='$nama',
        angkatan='$angkatan'
        WHERE id_siswa='$id'
    ");

    header("Location: siswa.php");
    exit;
}

$keyword = $_GET['cari'] ?? '';
$filter_angkatan = $_GET['angkatan'] ?? '';

$where = "WHERE 1=1";

if($keyword != ''){
    $where .= " AND (nama_siswa LIKE '%$keyword%' OR id_siswa LIKE '%$keyword%' OR angkatan LIKE '%$keyword%')";
}

if($filter_angkatan != ''){
    $where .= " AND angkatan='$filter_angkatan'";
}

$siswa = mysqli_query($conn,"
    SELECT * FROM siswa
    $where
    ORDER BY id_siswa DESC
");

$angkatan = mysqli_query($conn,"
    SELECT DISTINCT angkatan 
    FROM siswa 
    ORDER BY angkatan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Koperasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/global.css?v=17000">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=17000">
    <link rel="stylesheet" href="../assets/css/siswa.css?v=17000">
</head>

<body>

<div class="app">

<?php include '../includes/sidebar.php'; ?>

<main class="main-content">

<header class="topbar">
    <div>
        <h1>Data Siswa</h1>
        <p>Data siswa yang terdaftar</p>
    </div>

    <div class="top-info">
        <div><?= $_SESSION['nama']; ?></div>
        <div><?= date('d/m/Y'); ?></div>
    </div>
</header>

<form method="GET" class="filter-area">

    <div class="search-box">
    <input 
        type="text" 
        name="cari" 
        placeholder="Cari Siswa/Angkatan" 
        value="<?= htmlspecialchars($keyword); ?>">

    <button type="submit" class="search-btn">
        <i class="bi bi-search"></i>
    </button>
    </div>

    <div class="category-wrap">
        <select name="angkatan" class="category-select" onchange="this.form.submit()">
            <option value="">Semua Angkatan</option>

            <?php while($a = mysqli_fetch_assoc($angkatan)){ ?>
                <option value="<?= $a['angkatan']; ?>"
                    <?= ($filter_angkatan == $a['angkatan']) ? 'selected' : ''; ?>>
                    <?= $a['angkatan']; ?>
                </option>
            <?php } ?>
        </select>
        <i class="bi bi-caret-down-fill"></i>
    </div>

    <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
        Tambah Siswa <i class="bi bi-plus-lg"></i>
    </button>

</form>

<section class="table-wrap">

    <table class="table-siswa">
        <thead>
            <tr>
                <th>No.</th>
                <th>ID Siswa</th>
                <th>Nama Siswa</th>
                <th>Angkatan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            $no = 1;
            while($s = mysqli_fetch_assoc($siswa)){ 
            ?>
            <tr>
                <td><?= $no++; ?>.</td>
                <td><?= $s['id_siswa']; ?></td>
                <td><?= $s['nama_siswa']; ?></td>
                <td><?= $s['angkatan']; ?></td>
                <td class="aksi">
                    <button 
                        type="button" 
                        class="btn-edit" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalEdit<?= $s['id_siswa']; ?>">
                        <i class="bi bi-pencil-square"></i>
                        Edit
                    </button>
                </td>
            </tr>

            <div class="modal fade" id="modalEdit<?= $s['id_siswa']; ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Siswa</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" name="id_siswa" value="<?= $s['id_siswa']; ?>">

                                <div class="mb-3">
                                    <label>Nama Siswa</label>
                                    <input type="text" name="nama_siswa" class="form-control" value="<?= $s['nama_siswa']; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Angkatan</label>
                                    <input type="number" name="angkatan" class="form-control" value="<?= $s['angkatan']; ?>" required>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="update_siswa" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <?php } ?>
        </tbody>
    </table>

</section>

</main>

</div>

<div class="modal fade" id="modalTambahSiswa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Angkatan</label>
                        <input type="number" name="angkatan" class="form-control" placeholder="Contoh: 2024" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_siswa" class="btn btn-primary">Simpan Siswa</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>