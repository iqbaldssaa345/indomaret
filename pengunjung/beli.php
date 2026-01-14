<?php
include "../config/koneksi.php";

$id  = $_POST['id'];
$qty = $_POST['qty'];

$b = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM barang WHERE id='$id'"));
$sub = $b['harga'] * $qty;

mysqli_query($koneksi,"INSERT INTO transaksi VALUES(NULL, NOW(), '$sub')");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembelian Berhasil</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#005baa,#ffd100);
    min-height:100vh;
}

.card{
    border-radius:30px;
}

.icon-check{
    width:90px;
    height:90px;
    background:#28a745;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:45px;
    margin:0 auto 15px;
}

.btn-belanja{
    background:#005baa;
    color:white;
    border-radius:30px;
    font-weight:700;
}
.btn-belanja:hover{
    background:#003f7f;
    color:white;
}

.btn-riwayat{
    background:#ffd100;
    border-radius:30px;
    font-weight:700;
}
</style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
<div class="card shadow-lg p-4 text-center" style="max-width:420px; width:100%;">

    <div class="icon-check">✓</div>

    <h4 class="fw-bold text-success">Pembelian Berhasil!</h4>
    <p class="text-muted mb-2">Terima kasih sudah berbelanja di</p>
    <h5 class="fw-bold text-primary mb-3">KLIK INDOMARET</h5>

    <hr>

    <div class="text-start mb-3">
        <p class="mb-1"><b>Produk:</b> <?= $b['nama'] ?></p>
        <p class="mb-1"><b>Jumlah:</b> <?= $qty ?></p>
        <p class="mb-1"><b>Total Bayar:</b></p>
        <h4 class="text-danger fw-bold">Rp <?= number_format($sub) ?></h4>
    </div>

    <div class="d-grid gap-2 mt-3">
        <a href="index.php" class="btn btn-belanja">🛒 Lanjut Belanja</a>
        <a href="riwayat.php" class="btn btn-riwayat">📄 Lihat Riwayat</a>
    </div>

</div>
</div>

</body>
</html>
