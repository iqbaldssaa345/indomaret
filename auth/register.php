<?php
include "../config/koneksi.php";

$notif = "";

if(isset($_POST['daftar'])){
    $nama     = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $password = md5($_POST['password']); // cocok dengan data users
    $role     = "kasir";

    // CEK USERNAME
    $cek = mysqli_num_rows(
        mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username'")
    );

    if($cek > 0){
        $notif = "❌ Username sudah digunakan!";
    }else{
        mysqli_query(
            $koneksi,
            "INSERT INTO users (nama, username, password, role)
             VALUES ('$nama','$username','$password','$role')"
        );
        $notif = "✅ Registrasi berhasil! Silakan login.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register | Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #004aad, #ffd100);
    min-height:100vh;
}
.card{
    border:none;
    border-radius:28px;
}
.brand-bar{
    height:10px;
    border-radius:10px;
    background: linear-gradient(
        to right,
        #e31e24 0%, #e31e24 33%,
        #ffd100 33%, #ffd100 66%,
        #005baa 66%, #005baa 100%
    );
}
.btn-indomaret{
    background:#005baa;
    color:white;
    border-radius:30px;
    padding:12px;
    font-weight:600;
}
.btn-indomaret:hover{
    background:#003f7f;
}
.form-control{
    border-radius:30px;
    padding:12px;
}
</style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
<div class="card shadow-lg p-4" style="max-width:420px;width:100%;">

<div class="brand-bar mb-3"></div>

<h4 class="fw-bold text-center text-primary mb-1">REGISTER AKUN</h4>
<p class="text-muted text-center mb-3">Kasir / Staff Indomaret</p>

<?php if($notif){ ?>
<div class="alert alert-info text-center"><?= $notif ?></div>
<?php } ?>

<form method="post">

<div class="mb-3">
<input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
</div>

<div class="mb-3">
<input type="text" name="username" class="form-control" placeholder="Username" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<button name="daftar" class="btn btn-indomaret w-100 mb-3">
📝 DAFTAR
</button>

<div class="text-center">
<small class="text-muted">
Sudah punya akun?
<a href="login.php" class="fw-bold text-primary text-decoration-none">Login</a>
</small>
</div>

</form>

</div>
</div>

</body>
</html>
