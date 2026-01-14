<?php
session_start();
include "../config/koneksi.php";

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = $_POST['password'];
$md5pass  = md5($password);

/*
Cek:
1. password plaintext
2. password md5
*/
$query = mysqli_query($koneksi, "
    SELECT * FROM users 
    WHERE username='$username' 
    AND (password='$password' OR password='$md5pass')
");

$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['login'] = true;
    $_SESSION['id']    = $data['id'];
    $_SESSION['nama']  = $data['nama'];
    $_SESSION['role']  = $data['role'];

    if($data['role'] == 'admin'){
        header("Location: ../admin/index.php");
    }else{
        header("Location: ../kasir/transaksi.php");
    }
    exit;
}else{
    header("Location: login.php?error=1");
    exit;
}
