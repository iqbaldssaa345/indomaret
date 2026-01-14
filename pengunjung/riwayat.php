<?php
include "../config/koneksi.php";
$data = mysqli_query($koneksi,"SELECT * FROM transaksi ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Belanja | Klik Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f3f6fb;}

.navbar{background:#005baa;}

.card{
    border-radius:20px;
}

.badge-total{
    background:#ffd100;
    color:#000;
    font-weight:700;
}

.table thead{
    background:#005baa;
    color:#fff;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow">
<div class="container">
    <span class="navbar-brand fw-bold">🧾 Riwayat Belanja</span>
    <a href="index.php" class="btn btn-warning">⬅ Kembali Belanja</a>
</div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

<div class="card shadow p-4">

<h5 class="fw-bold mb-3">Daftar Transaksi</h5>

<div class="table-responsive">
<table class="table table-bordered align-middle text-center">

<thead>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Total Bayar</th>
</tr>
</thead>

<tbody>
<?php
$no=1; 
$total_semua=0;

while($d=mysqli_fetch_assoc($data)){
$total_semua += $d['total'];
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= date('d-m-Y H:i', strtotime($d['tanggal'])) ?></td>
    <td class="text-danger fw-bold">Rp <?= number_format($d['total']) ?></td>
</tr>
<?php } ?>

<?php if(mysqli_num_rows($data)==0){ ?>
<tr>
    <td colspan="3" class="text-muted">Belum ada transaksi</td>
</tr>
<?php } ?>
</tbody>

<tfoot>
<tr>
    <th colspan="2">Total Semua Belanja</th>
    <th class="text-success fw-bold">Rp <?= number_format($total_semua) ?></th>
</tr>
</tfoot>

</table>
</div>

</div>
</div>

</body>
</html>
