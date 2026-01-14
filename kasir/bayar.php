<?php
session_start();
include "../config/koneksi.php";

if(empty($_SESSION['cart'])){
    header("Location: index.php"); exit;
}

$total=0;
foreach($_SESSION['cart'] as $id=>$qty){
    $b=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT harga FROM barang WHERE id='$id'"));
    $total += $b['harga']*$qty;
}

mysqli_query($koneksi,"INSERT INTO transaksi VALUES(NULL,NOW(),'$total')");
$trx_id = mysqli_insert_id($koneksi);

foreach($_SESSION['cart'] as $id=>$qty){
    mysqli_query($koneksi,"INSERT INTO transaksi_detail VALUES(NULL,'$trx_id','$id','$qty')");
}

unset($_SESSION['cart']);
header("Location: index.php?success=1");
