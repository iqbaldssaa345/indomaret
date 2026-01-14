<?php
session_start();
include "../config/koneksi.php";
if($_SESSION['role']!="admin"){ die("Akses ditolak"); }
?>
<!DOCTYPE html>
<html>
<head>
<title>Tambah Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h4 class="fw-bold mb-3">➕ Tambah Barang</h4>

<form method="post" action="barang_simpan.php" class="card p-4 shadow rounded-4">

<label>Nama Barang</label>
<input type="text" name="nama" class="form-control mb-2" required>

<label>Harga</label>
<input type="number" name="harga" class="form-control mb-2" required>

<label>Stok</label>
<input type="number" name="stok" class="form-control mb-3" required>

<button class="btn btn-primary">💾 Simpan</button>
<a href="barang.php" class="btn btn-secondary">Batal</a>

</form>
</div>

</body>
</html>
