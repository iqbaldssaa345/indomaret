<?php
$koneksi = mysqli_connect("localhost","root","12345678","indomaret_db");
if(!$koneksi){
    die("Koneksi gagal");
}
session_start();
?>
