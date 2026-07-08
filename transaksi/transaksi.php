<?php
require_once '../config/auth.php';
require_once '../config/koneksi.php';

$menu = "transaksi";

/* keranjang dari kasir */
if(isset($_POST['keranjang_json'])){
    $_SESSION['keranjang'] = json_decode($_POST['keranjang_json'], true);
}

if(!isset($_SESSION['keranjang'])){
    $_SESSION['keranjang'] = [];
}

/* Selesai cetak struk */
if(isset($_GET['selesai_cetak'])){
    unset($_SESSION['keranjang']);
    unset($_SESSION['last_jual']);
    unset($_SESSION['last_dibayar']);
    unset($_SESSION['last_metode']);

    header("Location: transaksi.php");
    exit;
}


/* Tambah jumlah */
if(isset($_GET['plus'])){
    $id = $_GET['plus'];
    $_SESSION['keranjang'][$id]++;
    header("Location: transaksi.php");
    exit;
}

/* Kurangi jumlah */
if(isset($_GET['minus'])){
    $id = $_GET['minus'];

    if($_SESSION['keranjang'][$id] > 1){
        $_SESSION['keranjang'][$id]--;
    } else {
        unset($_SESSION['keranjang'][$id]);
    }

    header("Location: transaksi.php");
    exit;
}

/* Hapus barang */
if(isset($_GET['hapus'])){
    unset($_SESSION['keranjang'][$_GET['hapus']]);
    header("Location: transaksi.php");
    exit;
}

/* Simpan transaksi */
if(isset($_POST['simpan_transaksi'])){

    $id_siswa    = $_POST['id_siswa'];
    $metode      = $_POST['metode'];
    $status      = $_POST['status_pembayaran'];
    $dibayar     = $_POST['dibayar'];
    $tanggal     = date('Y-m-d');
    $grand_total = $_POST['grand_total'];

    if(empty($_SESSION['keranjang'])){
        echo "<script>alert('Keranjang masih kosong!'); window.location='transaksi.php';</script>";
        exit;
    }

    if($id_siswa == ""){
        echo "<script>alert('Pilih nama pembeli terlebih dahulu!'); window.location='transaksi.php';</script>";
        exit;
    }

    if($status == "Selesai" && $dibayar < $grand_total){
        echo "<script>alert('Uang dibayar belum cukup untuk status Selesai!'); window.location='transaksi.php';</script>";
        exit;
    }

    $id_user = $_SESSION['id_user'] ?? 0;

    $qPetugas = mysqli_query($conn,"
        SELECT id_petugas 
        FROM petugas_koperasi 
        WHERE id_user='$id_user' 
        LIMIT 1
    ");

    $petugas = mysqli_fetch_assoc($qPetugas);

    if($petugas){
        $id_petugas = $petugas['id_petugas'];
    } else {
        $qPetugas2 = mysqli_query($conn,"SELECT id_petugas FROM petugas_koperasi LIMIT 1");
        $petugas2 = mysqli_fetch_assoc($qPetugas2);
        $id_petugas = $petugas2['id_petugas'] ?? 1;
    }

    mysqli_query($conn,"
        INSERT INTO jual
        (id_siswa, id_petugas, tanggal_jual, grand_total)
        VALUES
        ('$id_siswa', '$id_petugas', '$tanggal', '$grand_total')
    ");

    $id_jual = mysqli_insert_id($conn);
    $_SESSION['last_jual'] = $id_jual;
    $_SESSION['last_dibayar'] = $dibayar;
    $_SESSION['last_metode'] = $metode;

    mysqli_query($conn,"
        INSERT INTO bayar
        (id_jual, status_bayar)
        VALUES
        ('$id_jual', '$status')
    ");

    $id_bayar = mysqli_insert_id($conn);

    foreach($_SESSION['keranjang'] as $id_barang => $jumlah){

        $qBarang = mysqli_query($conn,"
            SELECT * FROM barang 
            WHERE id_barang='$id_barang'
        ");

        $barang = mysqli_fetch_assoc($qBarang);

        $harga = $barang['harga'];
        $subtotal = $harga * $jumlah;
        $id_kategori = $barang['id_kategori'];

        mysqli_query($conn,"
            INSERT INTO detail_jual
            (id_jual, id_bayar, id_barang, id_kategori, quantity_barang, harga_satuan, subtotal)
            VALUES
            ('$id_jual', '$id_bayar', '$id_barang', '$id_kategori', '$jumlah', '$harga', '$subtotal')
        ");
    }

    if($status == "Selesai"){
    header("Location: transaksi.php?siap_cetak=1");
    } else {
        header("Location: pembayaran.php");
    }

    exit;
}

$total_belanja = 0;
$total_item = 0;

/* Data struk jika ada */
$showStruk = false;

if(isset($_SESSION['last_jual'])){
    $showStruk = true;
    $id_struk = $_SESSION['last_jual'];
    $dibayar_struk = $_SESSION['last_dibayar'] ?? 0;
    $metode_struk = $_SESSION['last_metode'] ?? '-';

    $jual_struk = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT jual.*, siswa.nama_siswa, petugas_koperasi.nama_petugas
        FROM jual
        LEFT JOIN siswa ON jual.id_siswa = siswa.id_siswa
        LEFT JOIN petugas_koperasi ON jual.id_petugas = petugas_koperasi.id_petugas
        WHERE jual.id_jual='$id_struk'
    "));

    $detail_struk = mysqli_query($conn,"
        SELECT detail_jual.*, barang.nama_barang
        FROM detail_jual
        LEFT JOIN barang ON detail_jual.id_barang = barang.id_barang
        WHERE detail_jual.id_jual='$id_struk'
    ");

    $kembalian_struk = $dibayar_struk - $jual_struk['grand_total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi - Koperasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/global.css?v=10000">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=10000">
    <link rel="stylesheet" href="../assets/css/transaksi.css?v=10000">

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #areaStruk, #areaStruk * {
                visibility: visible;
            }

            #areaStruk {
                position: absolute;
                left: 0;
                top: 0;
                width: 320px;
            }

            .modal-footer,
            .btn-close {
                display: none !important;
            }
        }

        .struk-box {
            width: 320px;
            margin: auto;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .struk-box h4,
        .struk-box p {
            text-align: center;
            margin: 3px 0;
        }

        .struk-line {
            border-top: 1px dashed #111;
            margin: 10px 0;
        }

        .struk-table {
            width: 100%;
        }

        .struk-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }
    </style>
</head>

<body>

<div class="app">

<?php include '../includes/sidebar.php'; ?>

<main class="main-content">

<header class="topbar">
    <div>
        <h1>Transaksi</h1>
        <p>Transaksi Penjualan</p>
    </div>

    <div class="top-info">
        <div><?= $_SESSION['nama']; ?></div>
        <div><?= date('d/m/Y'); ?></div>
    </div>
</header>

<form method="POST" id="formTransaksi">

<section class="transaksi-layout">

    <div class="keranjang-box">
        <h3><i class="bi bi-cart3"></i> Keranjang</h3>

        <table class="table-cart">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Barang</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th class="aksi-col">Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;

            if(empty($_SESSION['keranjang'])){
                echo "<tr><td colspan='6' class='text-center py-4'>Keranjang masih kosong</td></tr>";
            }

            foreach($_SESSION['keranjang'] as $id_barang => $jumlah){

                $q = mysqli_query($conn,"
                    SELECT barang.*, kategori_barang.nama_kategori
                    FROM barang
                    LEFT JOIN kategori_barang
                    ON barang.id_kategori = kategori_barang.id_kategori
                    WHERE barang.id_barang='$id_barang'
                ");

                $b = mysqli_fetch_assoc($q);

                if(!$b) continue;

                $subtotal = $b['harga'] * $jumlah;
                $total_belanja += $subtotal;
                $total_item += $jumlah;

                $gambar = "../assets/img/barang/".$b['id_barang'].".jpg";
            ?>

                <tr>
                    <td><?= $no++; ?>.</td>

                    <td>
                        <div class="barang-info">
                            <div class="cart-img">
                                <?php if(file_exists($gambar)){ ?>
                                    <img src="<?= $gambar; ?>">
                                <?php }else{ ?>
                                    Gambar
                                <?php } ?>
                            </div>

                            <div>
                                <b><?= $b['nama_barang']; ?></b>
                                <small><?= $b['nama_kategori']; ?></small>
                            </div>
                        </div>
                    </td>

                    <td>Rp <?= number_format($b['harga'],0,',','.'); ?></td>

                    <td>
                        <div class="qty-box">
                            <a href="?minus=<?= $b['id_barang']; ?>">−</a>
                            <span><?= $jumlah; ?></span>
                            <a href="?plus=<?= $b['id_barang']; ?>">+</a>
                        </div>
                    </td>

                    <td>Rp <?= number_format($subtotal,0,',','.'); ?></td>

                    <td>
                        <a href="?hapus=<?= $b['id_barang']; ?>" class="btn-delete"
                           onclick="return confirm('Hapus barang ini dari keranjang?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>

            <?php } ?>
            </tbody>
        </table>

        <div class="cart-total">
            <div>
                <b>Total Item</b>
                <b><?= $total_item; ?></b>
            </div>

            <div>
                <b>Total Belanja</b>
                <b>Rp <?= number_format($total_belanja,0,',','.'); ?></b>
            </div>
        </div>
    </div>

    <div class="payment-box">

        <div class="buyer-box">
            <h4>Nama Pembeli</h4>

            <input type="text" id="cariSiswa" class="form-control" placeholder="Ketik nama siswa..." autocomplete="off">
            <input type="hidden" name="id_siswa" id="idSiswa">

            <div id="rekomendasiSiswa" class="rekomendasi-box"></div>
        </div>

        <div class="metode-box">
            <h4>Metode Pembayaran</h4>

            <div class="metode-group">
                <label>
                    <input type="radio" name="metode" value="Tunai" checked>
                    <span><i class="bi bi-cash"></i> TUNAI</span>
                </label>

                <label>
                    <input type="radio" name="metode" value="QRIS">
                    <span><i class="bi bi-qr-code"></i> QRIS</span>
                </label>
            </div>
        </div>

        <div class="summary-box">

            <div>
                <b>Total Belanja</b>
                <b>Rp <?= number_format($total_belanja,0,',','.'); ?></b>
            </div>

            <div>
                <b>Dibayar</b>
                <input type="number" id="dibayar" name="dibayar" value="0">
            </div>

            <div>
                <b>Kembalian</b>
                <b id="kembalian" class="text-danger">Rp 0</b>
            </div>

            <div>
                <b>Status Pembayaran</b>

                <select name="status_pembayaran" id="statusPembayaran" class="form-select status-select">
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>

        </div>

        <input type="hidden" name="total_item" value="<?= $total_item; ?>">
        <input type="hidden" name="grand_total" value="<?= $total_belanja; ?>">

        <button type="submit" name="simpan_transaksi" class="btn-save">
            <i class="bi bi-save"></i>
            Simpan Transaksi
        </button>

       <button type="button" id="btnCetak" class="btn-print"
            onclick="bukaStruk()" <?= $showStruk ? '' : 'disabled'; ?>>
            <i class="bi bi-printer"></i>
            Cetak Struk
        </button>

    </div>

</section>

</form>

</main>

</div>

<?php if($showStruk){ ?>
<div class="modal fade" id="modalStruk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Struk Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="location.href='kasir.php'"></button>
            </div>

            <div class="modal-body">

                <div id="areaStruk" class="struk-box">

                    <h4>KOPERASI SEKOLAH</h4>
                    <p>Struk Pembayaran</p>

                    <div class="struk-line"></div>

                    <table class="struk-table">
                        <tr>
                            <td>No Transaksi</td>
                            <td class="right"><?= $jual_struk['id_jual']; ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal</td>
                            <td class="right"><?= date('d/m/Y', strtotime($jual_struk['tanggal_jual'])); ?></td>
                        </tr>
                        <tr>
                            <td>Pembeli</td>
                            <td class="right"><?= $jual_struk['nama_siswa']; ?></td>
                        </tr>
                        <tr>
                            <td>Petugas</td>
                            <td class="right"><?= $jual_struk['nama_petugas'] ?? 'Administrator'; ?></td>
                        </tr>
                        <tr>
                            <td>Metode</td>
                            <td class="right"><?= $metode_struk; ?></td>
                        </tr>
                    </table>

                    <div class="struk-line"></div>

                    <table class="struk-table">
                        <?php while($d = mysqli_fetch_assoc($detail_struk)){ ?>
                            <tr>
                                <td>
                                    <?= $d['nama_barang']; ?><br>
                                    <?= $d['quantity_barang']; ?> x Rp <?= number_format($d['harga_satuan'],0,',','.'); ?>
                                </td>
                                <td class="right">
                                    Rp <?= number_format($d['subtotal'],0,',','.'); ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>

                    <div class="struk-line"></div>

                    <table class="struk-table">
                        <tr>
                            <td><b>Total</b></td>
                            <td class="right"><b>Rp <?= number_format($jual_struk['grand_total'],0,',','.'); ?></b></td>
                        </tr>
                        <tr>
                            <td>Dibayar</td>
                            <td class="right">Rp <?= number_format($dibayar_struk,0,',','.'); ?></td>
                        </tr>
                        <tr>
                            <td>Kembali</td>
                            <td class="right">Rp <?= number_format($kembalian_struk,0,',','.'); ?></td>
                        </tr>
                    </table>

                    <div class="struk-line"></div>

                    <p>Terima kasih</p>

                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="location.href='kasir.php'">
                    Kembali ke Kasir
                </button>

               <button type="button" class="btn btn-primary" onclick="cetakSelesai()">
                    Cetak Struk
                </button>
            </div>

        </div>
    </div>
</div>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
let total = <?= $total_belanja; ?>;
let inputBayar = document.getElementById('dibayar');
let kembalian = document.getElementById('kembalian');
let statusPembayaran = document.getElementById('statusPembayaran');
let btnCetak = document.getElementById('btnCetak');

inputBayar.addEventListener('input', function(){
    let bayar = parseInt(this.value) || 0;
    let kembali = bayar - total;

    if(kembali < 0){
        kembalian.innerHTML = 'Rp 0';
    }else{
        kembalian.innerHTML = 'Rp ' + kembali.toLocaleString('id-ID');
    }
});

statusPembayaran.addEventListener('change', function(){
    if(this.value === 'Selesai'){
        btnCetak.disabled = false;
    }else{
        btnCetak.disabled = true;
    }
});

/* Search siswa */
let dataSiswa = [
<?php
$siswa2 = mysqli_query($conn,"SELECT * FROM siswa ORDER BY nama_siswa ASC");
while($s = mysqli_fetch_assoc($siswa2)){
?>
    {
        id: "<?= $s['id_siswa']; ?>",
        nama: "<?= $s['nama_siswa']; ?>",
        angkatan: "<?= $s['angkatan']; ?>"
    },
<?php } ?>
];

let inputSiswa = document.getElementById('cariSiswa');
let boxSiswa = document.getElementById('rekomendasiSiswa');
let idSiswa = document.getElementById('idSiswa');

inputSiswa.addEventListener('input', function(){
    let keyword = this.value.toLowerCase();
    boxSiswa.innerHTML = '';

    if(keyword.length === 0){
        boxSiswa.style.display = 'none';
        return;
    }

    let hasil = dataSiswa.filter(s => s.nama.toLowerCase().includes(keyword));

    if(hasil.length === 0){
        boxSiswa.style.display = 'none';
        return;
    }

    hasil.forEach(s => {
        let item = document.createElement('div');
        item.className = 'rekomendasi-item';
        item.innerHTML = s.nama + ' - ' + s.angkatan;

        item.onclick = function(){
            inputSiswa.value = s.nama + ' - ' + s.angkatan;
            idSiswa.value = s.id;
            boxSiswa.style.display = 'none';
        }

        boxSiswa.appendChild(item);
    });

    boxSiswa.style.display = 'block';
});

document.getElementById('formTransaksi').addEventListener('submit', function(e){
    if(Object.keys(<?= json_encode($_SESSION['keranjang']); ?>).length === 0){
        e.preventDefault();
        alert('Keranjang masih kosong!');
        return;
    }

    if(idSiswa.value === ''){
        e.preventDefault();
        alert('Pilih nama pembeli terlebih dahulu!');
        return;
    }
});

</script>

<script>
function bukaStruk(){
    let modalStruk = new bootstrap.Modal(document.getElementById('modalStruk'));
    modalStruk.show();
}

function cetakSelesai(){
    window.print();

    setTimeout(function(){
        window.location.href = "transaksi.php?selesai_cetak=1";
    }, 500);
}
</script>

</body>
</html>