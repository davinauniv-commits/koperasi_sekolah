<?php
require_once '../config/auth.php';
require_once '../config/koneksi.php';

$menu = "petugas";

/* =========================
   TAMBAH PETUGAS
========================= */
if(isset($_POST['simpan_petugas'])){

    $nama_petugas = mysqli_real_escape_string($conn, $_POST['nama_petugas']);
    $no_hp        = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = mysqli_real_escape_string($conn, $_POST['password']);

    mysqli_query($conn,"
        INSERT INTO `user` (username, password)
        VALUES ('$username', '$password')
    ");

    $id_user = mysqli_insert_id($conn);

    mysqli_query($conn,"
        INSERT INTO petugas_koperasi (nama_petugas, no_hp, id_user)
        VALUES ('$nama_petugas', '$no_hp', '$id_user')
    ");

    header("Location: petugas.php");
    exit;
}

/* =========================
   UPDATE PETUGAS
========================= */
if(isset($_POST['update_petugas'])){

    $id_petugas   = $_POST['id_petugas'];
    $id_user      = $_POST['id_user'];
    $nama_petugas = mysqli_real_escape_string($conn, $_POST['nama_petugas']);
    $no_hp        = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = mysqli_real_escape_string($conn, $_POST['password']);

    mysqli_query($conn,"
        UPDATE petugas_koperasi SET
        nama_petugas='$nama_petugas',
        no_hp='$no_hp'
        WHERE id_petugas='$id_petugas'
    ");

    mysqli_query($conn,"
        UPDATE `user` SET
        username='$username',
        password='$password'
        WHERE id_user='$id_user'
    ");

    header("Location: petugas.php");
    exit;
}

/* =========================
   SEARCH
========================= */
$keyword = $_GET['cari'] ?? '';

$where = "WHERE 1=1";

if($keyword != ''){
    $keyword = mysqli_real_escape_string($conn, $keyword);

    $where .= " AND (
        petugas_koperasi.id_petugas LIKE '%$keyword%' OR
        petugas_koperasi.nama_petugas LIKE '%$keyword%' OR
        petugas_koperasi.no_hp LIKE '%$keyword%' OR
        user.username LIKE '%$keyword%'
    )";
}

$petugas = mysqli_query($conn,"
    SELECT 
        petugas_koperasi.id_petugas,
        petugas_koperasi.nama_petugas,
        petugas_koperasi.no_hp,
        petugas_koperasi.id_user,
        user.username,
        user.password
    FROM petugas_koperasi
    LEFT JOIN `user` ON petugas_koperasi.id_user = user.id_user
    $where
    ORDER BY petugas_koperasi.id_petugas DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Petugas Koperasi - Koperasi Sekolah</title>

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
        <h1>Petugas</h1>
        <p>Petugas Koperasi SMA Negeri 45 Jakarta</p>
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
            placeholder="Cari Petugas/Username/No HP" 
            value="<?= htmlspecialchars($keyword); ?>">

        <button type="submit" class="search-btn">
            <i class="bi bi-search"></i>
        </button>
    </div>

    <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambahPetugas">
        Tambah Petugas <i class="bi bi-plus-lg"></i>
    </button>

</form>

<section class="table-wrap">

    <table class="table-siswa">
        <thead>
            <tr>
                <th>No.</th>
                <th>ID Petugas</th>
                <th>Nama Petugas</th>
                <th>No HP</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            $no = 1;

            if(mysqli_num_rows($petugas) == 0){
                echo "<tr><td colspan='6' class='text-center py-4'>Belum ada data petugas</td></tr>";
            }

            while($p = mysqli_fetch_assoc($petugas)){ 
            ?>
            <tr>
                <td><?= $no++; ?>.</td>
                <td><?= $p['id_petugas']; ?></td>
                <td><?= $p['nama_petugas']; ?></td>
                <td><?= $p['no_hp']; ?></td>
                <td><?= $p['username']; ?></td>
                <td class="aksi">
                    <button 
                        type="button" 
                        class="btn-edit" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalEdit<?= $p['id_petugas']; ?>">
                        <i class="bi bi-pencil-square"></i>
                        Edit
                    </button>
                </td>
            </tr>

            <div class="modal fade" id="modalEdit<?= $p['id_petugas']; ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Petugas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" name="id_petugas" value="<?= $p['id_petugas']; ?>">
                                <input type="hidden" name="id_user" value="<?= $p['id_user']; ?>">

                                <div class="mb-3">
                                    <label>Nama Petugas</label>
                                    <input type="text" name="nama_petugas" class="form-control" value="<?= $p['nama_petugas']; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>No HP</label>
                                    <input type="text" name="no_hp" class="form-control" value="<?= $p['no_hp']; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" value="<?= $p['username']; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Password</label>
                                    <input type="text" name="password" class="form-control" value="<?= $p['password']; ?>" required>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="update_petugas" class="btn btn-primary">Simpan Perubahan</button>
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

<div class="modal fade" id="modalTambahPetugas" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Petugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Petugas</label>
                        <input type="text" name="nama_petugas" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="text" name="password" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_petugas" class="btn btn-primary">Simpan Petugas</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>