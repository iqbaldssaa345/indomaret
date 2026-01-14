<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Indomaret</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#005baa,#ffd100);
    min-height:100vh;
}

.login-card{
    border-radius:22px;
}

.btn-login{
    background:#005baa;
    color:#fff;
    font-weight:700;
    border-radius:30px;
}
.btn-login:hover{
    background:#004080;
    color:#fff;
}

.brand-bar{
    height:8px;
    background: linear-gradient(
        to right,
        #e31e24 0%, #e31e24 33%,
        #ffd100 33%, #ffd100 66%,
        #005baa 66%, #005baa 100%
    );
    border-radius:10px;
}
</style>
</head>

<body>

<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">

<div class="card login-card shadow-lg p-4" style="max-width:420px;width:100%;">

<div class="brand-bar mb-3"></div>

<div class="text-center mb-3">
    <img src="../asset/img/31d960427867c5581ce3c8813fd1bd56.jpg" style="max-width:160px">
    <h5 class="fw-bold mt-2 text-primary">Login Admin / Kasir</h5>
</div>

<form method="post" action="proses_login.php">

<div class="mb-3">
    <label class="form-label fw-semibold">Username</label>
    <input type="text" name="username" class="form-control rounded-pill" placeholder="Masukkan username" required>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Password</label>
    <input type="password" name="password" class="form-control rounded-pill" placeholder="Masukkan password" required>
</div>

<button class="btn btn-login w-100 py-2 mt-2">
    🔐 Login
</button>

</form>

<hr>

<div class="text-center small text-muted">
    Sistem Mini Market • Localhost AppServ
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
