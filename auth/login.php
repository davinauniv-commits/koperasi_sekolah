<?php
session_start();
require_once '../config/koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: ../transaksi/kasir.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' LIMIT 1");
    $data = mysqli_fetch_assoc($query);

    if ($data && $password == $data['password']) {
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_user'] ?? 'Administrator';

        header("Location: ../transaksi/kasir.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Koperasi Sekolah</title>

    <link rel="stylesheet" href="../assets/css/global.css?v=9999">
    <link rel="stylesheet" href="../assets/css/login.css?v=9999">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
    
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="login-page">

<div class="login-box">
    <div class="login-left">
        <img src="../assets/img/logo/logo.png" class="logo-login">
        <h1 class="fw-bold">Koperasi Sekolah</h1>
        <p>SMA Negeri 45 Jakarta</p>
    </div>

    <div class="login-right">
        <h3 class="fw-bold mb-2">Login Petugas</h3>
        <p class="text-muted mb-4">Masukkan username dan password.</p>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" autocomplete="off" required>
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" autocomplete="off" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">
                Masuk
            </button>
        </form>
    </div>
</div>

</body>
</html>