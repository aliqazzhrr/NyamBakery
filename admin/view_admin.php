<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';

/** @var mysqli $conn */

cekRole('admin');

$akses = getAkses();

if($akses['admin_view'] != 1){
    header("Location: admin.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$query = mysqli_query($conn,"
    SELECT *
    FROM admin
    WHERE id='$id'
");

$admin = mysqli_fetch_assoc($query);

if(!$admin){
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Detail Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="card-custom p-4">

    <h2 class="page-title mb-4">
        👁️ Detail Admin
    </h2>

    <table class="table">

        <tr>
            <th width="200">Nama Lengkap</th>
            <td><?= $admin['nama_lengkap']; ?></td>
        </tr>

        <tr>
            <th>Username</th>
            <td><?= $admin['username']; ?></td>
        </tr>

        <tr>
            <th>Password</th>
            <td><?= $admin['password']; ?></td>
        </tr>

        <tr>
    <th>No WhatsApp</th>
    <td><?= $admin['no_wa']; ?></td>
</tr>

        <tr>
            <th>Role</th>
            <td><?= $admin['role']; ?></td>
        </tr>

        <tr>
            <th>Status</th>
            <td><?= $admin['status']; ?></td>
        </tr>

        <tr>
            <th>Tanggal Dibuat</th>
            <td><?= $admin['created_at']; ?></td>
        </tr>

    </table>

   <a href="admin.php"
       class="btn-back">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</div>

</div>

</body>
</html>