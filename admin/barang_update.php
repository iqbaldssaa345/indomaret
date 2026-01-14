<?php
include "../config/koneksi.php";

$id    = $_POST['id'];
$nama  = $_POST['nama'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];

mysqli_query($koneksi,"UPDATE barang SET 
nama='$nama', harga='$harga', stok='$stok' WHERE id='$id'");

header("Location: barang.php");
