<?php
include "../config/koneksi.php";
$notif="";

if(isset($_POST['beli'])){
    $id  = $_POST['id'];
    $qty = $_POST['qty'];

    $b = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM barang WHERE id='$id'"));

    if($b && $b['stok'] >= $qty){

        $sub = $b['harga'] * $qty;

        mysqli_query($koneksi,"INSERT INTO transaksi VALUES(NULL, NOW(), '$sub')");
        $tid = mysqli_insert_id($koneksi);

        mysqli_query($koneksi,"INSERT INTO transaksi_detail VALUES(NULL,'$tid','$id','$qty','$sub')");
        mysqli_query($koneksi,"UPDATE barang SET stok = stok - $qty WHERE id='$id'");

        $notif = "✅ Transaksi berhasil disimpan!";
    }else{
        $notif = "❌ Stok tidak mencukupi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir | Klik Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f3f6fb;}
.navbar{background:#005baa;}

.card{
    border-radius:20px;
    border:none;
}

.btn-add{
    background:#ffd100;
    font-weight:700;
    border-radius:25px;
}
.btn-add:hover{background:#ffcc00;}

.total-box{
    background:linear-gradient(135deg,#005baa,#003f7f);
    color:white;
    border-radius:18px;
    padding:18px;
}

.table thead{
    background:#005baa;
    color:white;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark shadow sticky-top">
<div class="container">
    <span class="navbar-brand fw-bold">💳 KASIR INDOMARET</span>
    <div>
        <a href="../pengunjung/index.php" class="btn btn-warning btn-sm">🛒 Toko</a>
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-4">

<?php if($notif){ ?>
<div class="alert alert-info text-center fw-bold shadow-sm"><?= $notif ?></div>
<?php } ?>

<div class="row g-4">

<!-- INPUT BARANG -->
<div class="col-md-4">
<div class="card shadow p-4">

<h5 class="fw-bold mb-3 text-primary">Tambah Transaksi</h5>

<form method="post">

<div class="mb-3">
<label class="form-label fw-semibold">Barang</label>
<select name="id" class="form-select rounded-pill" required>
<option value="">-- Pilih Barang --</option>
<?php
$q=mysqli_query($koneksi,"SELECT * FROM barang");
while($d=mysqli_fetch_assoc($q)){
echo "<option value='$d[id]'>$d[nama] | Stok $d[stok]</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Qty</label>
<input type="number" name="qty" class="form-control rounded-pill" value="1" min="1" required>
</div>

<button name="beli" class="btn btn-add w-100 py-2">➕ Simpan Transaksi</button>

</form>

</div>
</div>

<!-- RIWAYAT -->
<div class="col-md-8">
<div class="card shadow p-4">

<h5 class="fw-bold mb-3 text-primary">🧾 Transaksi Terakhir</h5>

<div class="table-responsive">
<table class="table table-bordered text-center align-middle">

<thead>
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Total</th>
</tr>
</thead>

<tbody>

<?php
$no=1; 
$rt=mysqli_query($koneksi,"SELECT * FROM transaksi ORDER BY id DESC LIMIT 10");
$total_hari=0;

while($t=mysqli_fetch_assoc($rt)){
$total_hari += $t['total'];
?>
<tr>
<td><?= $no++ ?></td>
<td><?= date('d-m-Y H:i',strtotime($t['tanggal'])) ?></td>
<td class="text-danger fw-bold">Rp <?= number_format($t['total']) ?></td>
</tr>
<?php } ?>

<?php if(mysqli_num_rows($rt)==0){ ?>
<tr>
<td colspan="3" class="text-muted">Belum ada transaksi</td>
</tr>
<?php } ?>

</tbody>
</table>
</div>

<div class="total-box text-center mt-3">
Total 10 Transaksi Terakhir
<h4 class="fw-bold mt-1">Rp <?= number_format($total_hari) ?></h4>
</div>

</div>
</div>

</div>
</div>

</body>
</html>
