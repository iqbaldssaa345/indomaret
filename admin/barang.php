<?php
session_start();
include "../config/koneksi.php";

if($_SESSION['role']!="admin"){
    die("Akses ditolak");
}

$data = mysqli_query($koneksi,"SELECT * FROM barang ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f3f6fb;}
.card{
    border:none;
    border-radius:18px;
}
.table th{background:#005baa;color:white;}
.btn{border-radius:12px;}
</style>
</head>
<body>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">📦 Data Barang</h4>
    <a href="barang_tambah.php" class="btn btn-primary">➕ Tambah Barang</a>
</div>

<div class="card shadow p-3">
<table class="table table-bordered table-hover text-center align-middle">
<tr>
<th>No</th>
<th>Nama Barang</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td class="text-start"><?= $d['nama'] ?></td>
<td>Rp <?= number_format($d['harga']) ?></td>
<td><?= $d['stok'] ?></td>
<td>
    <a href="barang_edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
    <a href="barang_hapus.php?id=<?= $d['id'] ?>" 
       onclick="return confirm('Yakin hapus barang ini?')" 
       class="btn btn-danger btn-sm">🗑 Hapus</a>
</td>
</tr>
<?php } ?>

</table>
</div>

<a href="index.php" class="btn btn-secondary mt-3">⬅ Kembali ke Dashboard</a>

</div>

</body>
</html>
