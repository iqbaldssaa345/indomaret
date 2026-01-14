<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Klik Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6fb;
    font-family:'Segoe UI',sans-serif;
}

/* TOP BAR */
.topbar{
    background:#005baa;
    color:#fff;
    font-size:13px;
}

/* NAVBAR */
.navbar-main{
    background:#fff;
}
.navbar-brand{
    font-weight:900;
    color:#005baa !important;
}

/* SEARCH */
.search-input{
    border-radius:30px 0 0 30px;
}
.search-btn{
    border-radius:0 30px 30px 0;
    background:#ffd100;
    border:none;
    font-weight:700;
}

/* SLIDER */
.carousel-item img{
    height:300px;
    object-fit:cover;
    border-radius:18px;
}

/* KATEGORI */
.cat-card{
    background:#fff;
    border-radius:18px;
    padding:14px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,.1);
    transition:.25s;
    cursor:pointer;
}
.cat-card:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 25px rgba(0,0,0,.18);
}
.cat-card img{
    height:55px;
    margin-bottom:6px;
}

/* PRODUK */
.product-card{
    border:none;
    border-radius:22px;
    transition:.25s;
}
.product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 35px rgba(0,0,0,.2);
}
.card-img-top{
    height:150px;
    object-fit:contain;
}
.price{
    color:#e31e24;
    font-weight:800;
}
.btn-add{
    background:#ffd100;
    border:none;
    font-weight:700;
    border-radius:25px;
}
.btn-add:hover{
    background:#ffcc00;
}
.badge-stok{
    background:#005baa;
    border-radius:12px;
}
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar py-1 text-center">
    Download App Klik Indomaret • Promo Setiap Hari
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-main shadow sticky-top">
<div class="container">

<a class="navbar-brand" href="#">KLIK INDOMARET</a>

<form class="d-flex w-50">
    <input class="form-control search-input" placeholder="Cari produk favoritmu...">
    <button class="btn search-btn">🔍</button>
</form>

<div class="d-flex gap-2">
    <a href="#" class="btn btn-outline-secondary">🛒</a>
    <a href="../auth/login.php" class="btn btn-outline-primary">Masuk</a>
    <a href="../auth/register.php" class="btn btn-primary">Daftar</a>
</div>

</div>
</nav>

<!-- SLIDER -->
<div class="container mt-4">
<div id="slide" class="carousel slide" data-bs-ride="carousel">

<div class="carousel-indicators">
<button data-bs-target="#slide" data-bs-slide-to="0" class="active"></button>
<button data-bs-target="#slide" data-bs-slide-to="1"></button>
</div>

<div class="carousel-inner shadow">
<div class="carousel-item active">
<img src="../asset/img/9aaee7aa-20d8-4467-b8fe-8e2c3eca18dd.webp" class="d-block w-100">
</div>
<div class="carousel-item">
<img src="../asset/img/d6ffc93d-50c1-422f-ba56-50b85ac223c7.jpg" class="d-block w-100">
</div>
</div>

<button class="carousel-control-prev" data-bs-target="#slide" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>
<button class="carousel-control-next" data-bs-target="#slide" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>
</div>

<!-- KATEGORI -->
<div class="container mt-5">
<div class="d-flex justify-content-between mb-3">
<h5 class="fw-bold">Kategori Belanja</h5>
<a href="#" class="text-primary fw-semibold text-decoration-none">Lihat Semua</a>
</div>

<div class="row g-3 text-center">
<?php
$kategori = [
["Makanan","1046/1046784"],
["Minuman","2738/2738730"],
["Ibu & Anak","2913/2913465"],
["Kebersihan","3081/3081559"],
["Rumah","2934/2934881"],
["Perawatan","1076/1076928"]
];
foreach($kategori as $k){
?>
<div class="col-4 col-md-2">
<div class="cat-card">
<img src="https://cdn-icons-png.flaticon.com/512/<?= $k[1] ?>.png">
<div class="small fw-semibold"><?= $k[0] ?></div>
</div>
</div>
<?php } ?>
</div>
</div>

<!-- PRODUK -->
<div class="container mt-5">
<h5 class="fw-bold mb-3">🔥 Produk Populer</h5>

<div class="row g-4">
<?php
$q=mysqli_query($koneksi,"SELECT * FROM barang");
while($d=mysqli_fetch_assoc($q)){
?>
<div class="col-6 col-md-4 col-lg-3">
<div class="card product-card h-100 position-relative">

<span class="badge badge-stok position-absolute m-2">
Stok <?= $d['stok'] ?>
</span>

<img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" class="card-img-top p-3">

<div class="card-body d-flex flex-column">
<h6 class="fw-semibold"><?= $d['nama'] ?></h6>
<div class="price mb-2">Rp <?= number_format($d['harga']) ?></div>

<form method="post" action="beli.php" class="mt-auto">
<input type="hidden" name="id" value="<?= $d['id'] ?>">
<input type="hidden" name="qty" value="1">
<button class="btn btn-add w-100">🛒 Tambah</button>
</form>
</div>

</div>
</div>
<?php } ?>
</div>
</div>

<br><br>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
