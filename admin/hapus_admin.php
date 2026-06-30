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

if($akses['admin_hapus'] != 1){
    header("Location: admin.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

/* Tidak bisa menghapus akun sendiri */
if($id == $_SESSION['admin_id']){
    $_SESSION['error'] = "Tidak bisa menghapus akun sendiri.";
    header("Location: admin.php");
    exit;
}

/* Super Admin utama tidak bisa dihapus */
if($id == 1){
    $_SESSION['error'] = "Super Admin tidak dapat dihapus.";
    header("Location: admin.php");
    exit;
}

mysqli_query($conn,"
    DELETE FROM admin
    WHERE id='$id'
");

$_SESSION['success'] = "Admin berhasil dihapus.";

header("Location: admin.php");
exit;
?>