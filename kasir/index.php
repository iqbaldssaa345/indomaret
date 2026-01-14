<?php
session_start();
include "../config/koneksi.php";

if($_SESSION['role']!="kasir" && $_SESSION['role']!="admin"){
    die("Akses ditolak");
}

$barang = mysqli_query($koneksi,"SELECT * FROM barang ORDER BY nama ASC");

if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f3f6fb;font-size:15px;}

.navbar{background:#005baa;}

.card-produk{
    border:none;
    border-radius:18px;
    transition:.25s;
    height:100%;
}
.card-produk:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 25px rgba(0,0,0,.15);
}

.price{
    color:#d90429;
    font-weight:700;
}

.cart-box{
    border-radius:18px;
}

.qty{
    width:70px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow sticky-top">
<div class="container">
    <span class="navbar-brand fw-bold">💳 KASIR INDOMARET</span>
    <div>
        <a href="../admin/index.php" class="btn btn-light btn-sm">Dashboard</a>
        <a href="../auth/logout.php" class="btn btn-warning btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-4">

<div class="row g-4">

<!-- DAFTAR BARANG -->
<div class="col-lg-7">
<h5 class="fw-bold mb-3">🛒 Daftar Produk</h5>

<div class="row g-3">

<?php while($b=mysqli_fetch_assoc($barang)){ ?>
<div class="col-md-6">
<div class="card card-produk p-3">

<h6 class="fw-bold mb-1"><?= $b['nama'] ?></h6>
<div class="price mb-2">Rp <?= number_format($b['harga']) ?></div>

<form method="post" action="tambah_cart.php" class="d-flex gap-2">
<input type="hidden" name="id" value="<?= $b['id'] ?>">
<input type="number" name="qty" class="form-control form-control-sm qty" value="1" min="1" required>
<button class="btn btn-primary btn-sm flex-fill">Tambah</button>
</form>

</div>
</div>
<?php } ?>

</div>
</div>

<!-- KERANJANG -->
<div class="col-lg-5">
<h5 class="fw-bold mb-3">🧾 Keranjang</h5>

<div class="card cart-box shadow p-3">

<?php if(empty($_SESSION['cart'])){ ?>
<p class="text-muted text-center mb-0">Keranjang masih kosong</p>
<?php } else { ?>

<div class="table-responsive">
<table class="table table-sm align-middle">
<tr class="table-light">
<th>Barang</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>

<?php
$total=0;
foreach($_SESSION['cart'] as $id=>$qty){
    $b=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM barang WHERE id='$id'"));
    $sub=$b['harga']*$qty;
    $total+=$sub;
?>
<tr>
<td><?= $b['nama'] ?></td>
<td><?= $qty ?></td>
<td class="text-danger fw-bold">Rp <?= number_format($sub) ?></td>
</tr>
<?php } ?>
</table>
</div>

<hr>

<div class="d-flex justify-content-between align-items-center mb-3">
<span class="fw-bold">TOTAL</span>
<h4 class="fw-bold text-danger mb-0">Rp <?= number_format($total) ?></h4>
</div>

<div class="d-grid gap-2">
<a href="hapus_cart.php" class="btn btn-outline-danger btn-sm">🗑 Reset Keranjang</a>
<a href="bayar.php" class="btn btn-success btn-lg fw-bold">💰 BAYAR</a>
</div>

<?php } ?>

</div>
</div>

</div>
</div>

</body>
</html>
