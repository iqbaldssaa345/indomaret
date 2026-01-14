<?php
session_start();
include "../config/koneksi.php";

if($_SESSION['role']!="kasir" && $_SESSION['role']!="admin"){
    die("Akses ditolak");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Pelanggan | Kasir Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f3f6fb;}
.navbar{background:#005baa;}
.card{border-radius:20px;}
.badge-total{background:#ffd100;color:#000;}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow sticky-top">
<div class="container">
    <span class="navbar-brand fw-bold">🧾 TRANSAKSI PELANGGAN</span>
    <div>
        <a href="index.php" class="btn btn-warning btn-sm">⬅ Kasir</a>
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-4">

<div class="card shadow p-4">

<h5 class="fw-bold mb-3">Riwayat Transaksi Pelanggan</h5>

<div class="table-responsive">
<table class="table table-bordered align-middle text-center">
<thead class="table-primary">
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Barang</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th>Total Transaksi</th>
</tr>
</thead>
<tbody>

<?php
$no=1;

$q = mysqli_query($koneksi,"
SELECT 
    t.id,
    t.tanggal,
    t.total,
    b.nama,
    d.qty,
    d.subtotal
FROM transaksi t
JOIN transaksi_detail d ON t.id=d.transaksi_id
JOIN barang b ON d.barang_id=b.id
ORDER BY t.id DESC
");

if(mysqli_num_rows($q)>0){

while($d=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= date('d-m-Y H:i',strtotime($d['tanggal'])) ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['qty'] ?></td>
<td>Rp <?= number_format($d['subtotal']) ?></td>
<td>
<span class="badge badge-total">
Rp <?= number_format($d['total']) ?>
</span>
</td>
</tr>
<?php } }else{ ?>

<tr>
<td colspan="6" class="text-muted">Belum ada transaksi</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>

</div>

</div>

</body>
</html>
