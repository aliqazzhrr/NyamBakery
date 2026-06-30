<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| PROSES LOGIN
|--------------------------------------------------------------------------
*/

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string(
        $conn,
        trim($_POST['username'])
    );

    $password = mysqli_real_escape_string(
        $conn,
        trim($_POST['password'])
    );

    $query = mysqli_query($conn,"
        SELECT *
        FROM admin
        WHERE username='$username'
        AND password='$password'
        AND status='Aktif'
        LIMIT 1
    ");

    $berhasil = mysqli_num_rows($query) > 0;
    if($berhasil){

    $data = mysqli_fetch_assoc($query);

    $_SESSION['admin_id'] = $data['id'];
    $_SESSION['admin'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    $_SESSION['login_success'] =
        "Selamat datang ".$data['nama_lengkap'];

    header("Location: dashboard.php");
    exit;
}

    }else{
        ?>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: 'Username atau password salah',
            confirmButtonColor: '#dc3545'
        });
        </script>

        <?php
    }



?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Admin NyamBakery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

:root{
    --cream:#EEE5C2;
    --yellow:#FAD564;
    --lime:#D3DC7C;
    --green:#8EDB9D;
    --navy:#1B475D;
}

*{
    font-family:'Poppins',sans-serif;
}

body{
    background:linear-gradient(
    135deg,
    var(--cream),
    #f7f5eb
    );

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
}

.login-card{

    width:100%;
    max-width:420px;

    border:none;
    border-radius:25px;

    overflow:hidden;

    box-shadow:
    0 15px 35px rgba(0,0,0,.08);
}

.card-header{

    background:var(--navy);
    color:white;

    padding:30px;
    text-align:center;
}

.logo-circle{

    width:80px;
    height:80px;

    border-radius:50%;

    background:white;

    display:flex;
    justify-content:center;
    align-items:center;

    margin:auto;
    margin-bottom:15px;

    color:var(--navy);

    font-size:35px;
}

.card-body{
    padding:30px;
}

.form-control{

    border-radius:12px;
    padding:12px;

    border:1px solid #ddd;
}

.form-control:focus{

    border-color:var(--green);

    box-shadow:
    0 0 0 .2rem rgba(142,219,157,.25);
}

.btn-login{

    background:var(--navy);
    color:white;

    border:none;

    padding:12px;

    border-radius:12px;

    font-weight:600;
}

.btn-login:hover{

    background:#15384b;
    color:white;
}

.footer-text{

    text-align:center;
    font-size:13px;

    color:#777;

    margin-top:20px;
}

.badge-admin{

    background:var(--yellow);
    color:var(--navy);

    font-weight:600;
}

@media(max-width:576px){

    .card-body{
        padding:20px;
    }

    .card-header{
        padding:25px;
    }
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-4 col-md-6">

<div class="card login-card">

<div class="card-header">

<div class="logo-circle">
<i class="bi bi-shop"></i>
</div>

<h3 class="mb-2">
NyamBakery
</h3>

<span class="badge badge-admin">
Admin Panel
</span>

</div>

<div class="card-body">

<?php if(isset($error)): ?>

<div class="alert alert-danger">

<i class="bi bi-exclamation-triangle"></i>

<?= $error ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label class="mb-2">
Username
</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan username"
required>

</div>

<div class="mb-3">

<label class="mb-2">
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-login w-100">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

<div class="footer-text">

NyamBakery Management System

<br>

© <?= date('Y') ?>

</div>

</div>

</div>

</div>

</div>

</div>
</body>
</html>