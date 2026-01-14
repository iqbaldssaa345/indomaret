<?php
include "../config/koneksi.php";

$nama  = $_POST['nama'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];

mysqli_query($koneksi,"INSERT INTO barang VALUES(NULL,'$nama','$harga','$stok')");
header("Location: barang.php");
