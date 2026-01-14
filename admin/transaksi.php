<?php
session_start();
include "../config/koneksi.php";
if($_SESSION['role']!="admin"){ die("Akses ditolak"); }

$data = mysqli_query($koneksi,"
SELECT t.id, t.tanggal, t.total, b.nama, d.qty
FROM transaksi t
JOIN transaksi_detail d ON t.id=d.transaksi_id
JOIN barang b ON d.barang_id=b.id
ORDER BY t.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h4 class="fw-bold mb-3">📊 Data Transaksi</h4>

<a href="index.php" class="btn btn-secondary mb-3">⬅ Kembali</a>

<table class="table table-bordered text-center bg-white shadow">
<tr class="table-primary">
<th>No</th><th>Tanggal</th><th>Barang</th><th>Qty</th><th>Total</th>
</tr>
<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['qty'] ?></td>
<td class="text-danger fw-bold">Rp <?= number_format($d['total']) ?></td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
