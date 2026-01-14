<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>INDOMARET</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #005baa, #ffd100);
            min-height:100vh;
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

        .card{
            border-radius:30px;
            border:none;
        }

        .logo-box{
            display:flex;
            justify-content:center;
            align-items:center;
            margin:20px 0 10px;
        }

        .logo-box img{
            width:100%;
            max-width:220px;
        }

        .title{
            font-weight:800;
            color:#005baa;
            letter-spacing:1px;
        }

        .subtitle{
            font-size:14px;
        }

        .btn-indomaret{
            background:#005baa;
            color:white;
            border-radius:35px;
            padding:14px;
            font-weight:700;
            transition:.2s;
        }
        .btn-indomaret:hover{
            background:#003f7f;
            color:white;
            transform:translateY(-2px);
        }

        .btn-shop{
            background:#ffd100;
            border-radius:35px;
            padding:14px;
            color:#000;
            font-weight:800;
            transition:.2s;
        }
        .btn-shop:hover{
            background:#ffcc00;
            color:#000;
            transform:translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow-lg p-4 text-center" style="max-width:500px; width:100%;">

        <div class="brand-bar mb-3"></div>

        <!-- LOGO -->
        <div class="logo-box">
            <img src="asset/img/31d960427867c5581ce3c8813fd1bd56.jpg" alt="Indomaret Logo">
        </div>

        <h2 class="title mb-1">INDOMARET</h2>
        <p class="text-muted subtitle mb-3">Belanja Cepat • Praktis • Hemat</p>

        <hr>

        <div class="d-grid gap-3 mt-4">
            <a href="auth/login.php" class="btn btn-indomaret">
                🔐 Login Admin / Kasir
            </a>

            <a href="pengunjung/index.php" class="btn btn-shop">
                🛒 Mulai Belanja
            </a>
        </div>

        <p class="mt-4 small text-muted">
            © <?= date('Y') ?> INDOMARET
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
