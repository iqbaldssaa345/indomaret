<?php
session_start();
include "../config/koneksi.php";

if($_SESSION['role']!="admin"){
    die("Akses ditolak");
}

$jml_barang   = mysqli_num_rows(mysqli_query($koneksi,"SELECT id FROM barang"));
$jml_trx      = mysqli_num_rows(mysqli_query($koneksi,"SELECT id FROM transaksi"));
$pendapatan   = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT SUM(total) as t FROM transaksi"))['t'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Panel | Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(180deg,#eef3fb,#ffffff);
    min-height:100vh;
}

.navbar{background:#005baa;}

.header-box{
    background:white;
    border-radius:24px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.stat-card{
    border:none;
    border-radius:22px;
    color:white;
    transition:.3s;
    position:relative;
    overflow:hidden;
}
.stat-card:hover{transform:scale(1.04);}
.stat-card::after{
    content:"";
    position:absolute;
    right:-40px; bottom:-40px;
    width:120px; height:120px;
    background:rgba(255,255,255,.15);
    border-radius:50%;
}

.bg-blue{background:linear-gradient(135deg,#005baa,#003f7f);}
.bg-yellow{background:linear-gradient(135deg,#ffd100,#ffb700); color:#000;}
.bg-red{background:linear-gradient(135deg,#e31e24,#b81b16);}

.menu-card{
    border:none;
    border-radius:22px;
    transition:.3s;
    background:white;
}
.menu-card:hover{
    transform:translateY(-10px) scale(1.02);
    box-shadow:0 18px 35px rgba(0,0,0,.2);
}

.icon-box{
    width:82px;
    height:82px;
    border-radius:50%;
    background:#ffd100;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:38px;
    margin:0 auto 12px;
}

.clock{
    font-weight:bold;
    color:#ffd100;
}

.footer{
    text-align:center;
    font-size:13px;
    color:#777;
    margin-top:40px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow sticky-top">
<div class="container">
    <span class="navbar-brand fw-bold">🏪 ADMIN INDOMARET</span>
    <div>
        <span class="me-3 clock" id="clock"></span>
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-4">

<!-- HEADER -->
<div class="header-box mb-4 d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h4 class="fw-bold mb-1">Selamat Datang, Admin 👋</h4>
        <small class="text-muted">Kelola toko kamu dengan cepat & aman</small>
    </div>
    <div class="mt-3 mt-md-0">
        <a href="barang_tambah.php" class="btn btn-primary btn-sm me-2">➕ Tambah Barang</a>
        <a href="transaksi.php" class="btn btn-outline-primary btn-sm">📄 Riwayat Transaksi</a>
    </div>
</div>

<!-- STATISTIK -->
<div class="row g-4 mb-4">

<div class="col-md-4">
<div class="card stat-card bg-blue p-4 shadow text-center">
    <h6>Total Produk</h6>
    <h2 class="fw-bold"><?= $jml_barang ?></h2>
    <small>Item tersedia</small>
</div>
</div>

<div class="col-md-4">
<div class="card stat-card bg-yellow p-4 shadow text-center">
    <h6>Total Transaksi</h6>
    <h2 class="fw-bold"><?= $jml_trx ?></h2>
    <small>Penjualan tercatat</small>
</div>
</div>

<div class="col-md-4">
<div class="card stat-card bg-red p-4 shadow text-center">
    <h6>Total Pendapatan</h6>
    <h4 class="fw-bold">Rp <?= number_format($pendapatan) ?></h4>
    <small>Omset keseluruhan</small>
</div>
</div>

</div>

<!-- MENU -->
<div class="row g-4">

<div class="col-md-4">
<a href="barang.php" class="text-decoration-none text-dark">
<div class="card menu-card p-4 text-center">
    <div class="icon-box">📦</div>
    <h6 class="fw-bold">Kelola Barang</h6>
    <p class="small text-muted">Tambah, edit & hapus produk</p>
</div>
</a>
</div>

<div class="col-md-4">
<a href="transaksi.php" class="text-decoration-none text-dark">
<div class="card menu-card p-4 text-center">
    <div class="icon-box">📊</div>
    <h6 class="fw-bold">Data Transaksi</h6>
    <p class="small text-muted">Semua aktivitas kasir</p>
</div>
</a>
</div>

<div class="col-md-4">
<a href="../kasir/index.php" class="text-decoration-none text-dark">
<div class="card menu-card p-4 text-center">
    <div class="icon-box">💳</div>
    <h6 class="fw-bold">Menu Kasir</h6>
    <p class="small text-muted">Transaksi pelanggan</p>
</div>
</a>
</div>

</div>

<div class="footer">
    Sistem Minimarket © <?= date('Y') ?> | Project PHP MySQL
</div>

</div>

<script>
function updateClock(){
    const now = new Date();
    document.getElementById("clock").innerHTML =
        now.toLocaleDateString("id-ID") + " | " +
        now.toLocaleTimeString("id-ID");
}
setInterval(updateClock,1000);
updateClock();
</script>

</body>
</html>
