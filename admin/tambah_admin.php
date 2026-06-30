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

if($akses['admin_tambah'] != 1){
    header("Location: admin.php");
    exit;
}

if(isset($_POST['simpan'])){

    $nama     = mysqli_real_escape_string($conn,$_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);
    $no_wa = mysqli_real_escape_string($conn,$_POST['no_wa']);
    $role     = mysqli_real_escape_string($conn,$_POST['role']);
    $status   = mysqli_real_escape_string($conn,$_POST['status']);

    $cek = mysqli_query($conn,"
        SELECT id
        FROM admin
        WHERE username='$username'
    ");

    if(mysqli_num_rows($cek) > 0){
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

        <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Username sudah digunakan'
        }).then(() => {
            window.history.back();
        });
        </script>
        ";
        exit;
    }

    mysqli_query($conn,"
        INSERT INTO admin
        (
            username,
            password,
            no_wa
            nama_lengkap,
            role,
            status
        )
        VALUES
        (
            '$username',
            '$password',
            '$no_wa',
            '$nama',
            '$role',
            '$status'
        )
    ");

    $_SESSION['success'] = 'Admin berhasil ditambahkan';

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="card-custom p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title mb-0">
        👨‍💼 Tambah Admin
    </h2>

    <a href="admin.php"
       class="btn-back">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</div>

<div class="mb-3">
    <label>Nama Lengkap</label>
    <input type="text"
           name="nama_lengkap"
           class="form-control"
           required>
</div>

<div class="mb-3">
    <label>Username</label>
    <input type="text"
           name="username"
           class="form-control"
           required>
</div>

<div class="mb-3">
    <label>Password</label>
    <input type="text"
           name="password"
           class="form-control"
           required>
</div>

<div class="mb-3">
    <label>Nomor WhatsApp</label>
    <input type="text"
           name="no_wa"
           class="form-control"
           placeholder="08xxxxxxxxxx"
           required>
</div>

<div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-select">

        <option value="viewer">Viewer</option>
        <option value="editor">Editor</option>
        <option value="super_admin">Super Admin</option>

    </select>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">

        <option value="Aktif">Aktif</option>
        <option value="Nonaktif">Nonaktif</option>

    </select>
</div>

<div class="form-action">

    <a href="admin.php"
       class="btn-cancel">

        <i class="bi bi-x-circle"></i>
        Batal

    </a>

    <button type="submit"
            name="simpan"
            class="btn-save">

        <i class="bi bi-floppy"></i>
        Simpan Admin

    </button>

</div>

</form>
</div>
</div>

<?php if(isset($_SESSION['success'])): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= $_SESSION["success"]; ?>',
    timer: 1800,
    showConfirmButton: false
});
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

</body>
</html>