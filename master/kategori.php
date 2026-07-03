<?php
require_once '../config/auth.php';
require_once '../config/koneksi.php';

$menu = "kategori";

/* TAMBAH KATEGORI */
if(isset($_POST['simpan'])){

    $kategori = mysqli_real_escape_string($conn,$_POST['nama_kategori']);

    mysqli_query($conn,"
        INSERT INTO kategori_barang(nama_kategori)
        VALUES('$kategori')
    ");

    header("Location: kategori.php");
    exit;
}

/* HAPUS */
if(isset($_GET['hapus'])){

    $id=$_GET['hapus'];

    mysqli_query($conn,"
        DELETE FROM kategori_barang
        WHERE id_kategori='$id'
    ");

    header("Location: kategori.php");
    exit;
}

$data=mysqli_query($conn,"
SELECT *
FROM kategori_barang
ORDER BY id_kategori DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<title>Kategori Barang</title>
<link rel="stylesheet" href="../assets/css/global.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>
    <div class="app">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content">
    <div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">

<div>
    <h2 class="fw-bold">
    Kategori Barang
    </h2>
    <p>Pengelolaan kategori barang</p>
</div>

<button
    class="btn btn-primary"
    data-bs-toggle="modal"
    data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle"></i>
    Tambah Kategori
</button>

</div>
<table class="table table-bordered align-middle">
<thead class="table-dark">

<tr>
<th width="80">No</th>
<th>Nama Kategori</th>
<th width="150">Aksi</th>

</tr>

</thead>
<tbody>
    <?php
    $no=1;
    while($d=mysqli_fetch_assoc($data)){
    ?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama_kategori']; ?></td>

<td>
<a
    href="?hapus=<?= $d['id_kategori']; ?>"
    class="btn btn-danger btn-sm"
    onclick="return confirm('Hapus kategori?')">
    <i class="bi bi-trash"></i>
</a>
</td>
</tr>
    <?php } ?>

</tbody>
</table>
</div>
</div>
</div>

<!-- MODAL -->
<div
class="modal fade"
id="modalTambah">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header">
    <h5>Tambah Kategori</h5>

<button
    type="button"
    class="btn-close"
    data-bs-dismiss="modal">
</button>
</div>

<div class="modal-body">
    <label>Nama Kategori</label>
    <input
    type="text"
    name="nama_kategori"
    class="form-control"
    required>
</div>

<div class="modal-footer">

<button
class="btn btn-secondary"
data-bs-dismiss="modal">
Batal
</button>

    <button
        type="submit"
        name="simpan"
        class="btn btn-primary">
        Simpan
    </button>

</div>
</form>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>