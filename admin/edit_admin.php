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

if($akses['admin_edit'] != 1){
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

if(isset($_POST['update'])){

    $nama     = mysqli_real_escape_string($conn,$_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $no_wa = mysqli_real_escape_string($conn,$_POST['no_wa']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);
    $role     = mysqli_real_escape_string($conn,$_POST['role']);
    $status   = mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query($conn,"
        UPDATE admin
        SET
            nama_lengkap='$nama',
            username='$username',
            no_wa='$no_wa',
            password='$password',
            role='$role',
            status='$status'
        WHERE id='$id'
    ");

    $_SESSION['success'] = 'Admin berhasil diupdate';

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Admin</title>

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

    <div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title mb-0">
        ✏️ Edit Admin
    </h2>

   <a href="admin.php"
       class="btn-back">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</div>

    <form method="POST">

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text"
                   name="nama_lengkap"
                   class="form-control"
                   value="<?= $admin['nama_lengkap']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text"
                   name="username"
                   class="form-control"
                   value="<?= $admin['username']; ?>"
                   required>
        </div>

        

        <div class="mb-3">
            <label>Password</label>
            <input type="text"
                   name="password"
                   class="form-control"
                   value="<?= $admin['password']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Nomor WhatsApp</label>
            <input type="text"
                name="no_wa"
                class="form-control"
                value="<?= $admin['no_wa']; ?>"
                required>
        </div>

        <div class="mb-3">
            <label>Role</label>

            <select name="role"
                    class="form-select">

                <option value="viewer"
                <?= ($admin['role']=='viewer') ? 'selected' : ''; ?>>
                    Viewer
                </option>

                <option value="editor"
                <?= ($admin['role']=='editor') ? 'selected' : ''; ?>>
                    Editor
                </option>

                <option value="super_admin"
                <?= ($admin['role']=='super_admin') ? 'selected' : ''; ?>>
                    Super Admin
                </option>

            </select>

        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status"
                    class="form-select">

                <option value="Aktif"
                <?= ($admin['status']=='Aktif') ? 'selected' : ''; ?>>
                    Aktif
                </option>

                <option value="Nonaktif"
                <?= ($admin['status']=='Nonaktif') ? 'selected' : ''; ?>>
                    Nonaktif
                </option>

            </select>

        <a href="admin.php"
       class="btn-cancel">

        <i class="bi bi-x-circle"></i>
        Batal

    </a>

    <button type="submit"
            name="simpan"
            class="btn-save">

        <i class="bi bi-floppy"></i>
        Update Admin

    </button>

    </form>

</div>

</div>

</body>
</html>