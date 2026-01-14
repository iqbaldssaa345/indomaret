<?php
session_start();
include "../config/koneksi.php";
if($_SESSION['role']!="admin"){ die("Akses ditolak"); }

$id = $_GET['id'];
$d  = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM barang WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h4 class="fw-bold mb-3">✏ Edit Barang</h4>

<form method="post" action="barang_update.php" class="card p-4 shadow rounded-4">

<input type="hidden" name="id" value="<?= $d['id'] ?>">

<label>Nama Barang</label>
<input type="text" name="nama" value="<?= $d['nama'] ?>" class="form-control mb-2" required>

<label>Harga</label>
<input type="number" name="harga" value="<?= $d['harga'] ?>" class="form-control mb-2" required>

<label>Stok</label>
<input type="number" name="stok" value="<?= $d['stok'] ?>" class="form-control mb-3" required>

<button class="btn btn-warning">💾 Update</button>
<a href="barang.php" class="btn btn-secondary">Batal</a>

</form>
</div>

</body>
</html>
