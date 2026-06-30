<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';

/** @var mysqli $conn */

cekRole('promo');

$id = (int)($_GET['id'] ?? 0);

if($id <= 0){

    $_SESSION['error'] =
        'Voucher tidak ditemukan.';

    header("Location: voucher.php");
    exit;
}

$query = mysqli_query($conn,"
    SELECT *
    FROM voucher
    WHERE id='$id'
    LIMIT 1
");

$voucher = mysqli_fetch_assoc($query);

if(!$voucher){

    $_SESSION['error'] =
        'Data voucher tidak ditemukan.';

    header("Location: voucher.php");
    exit;
}

$hapus = mysqli_query($conn,"
    DELETE FROM voucher
    WHERE id='$id'
");

if($hapus){

    $_SESSION['success'] =
        'Voucher berhasil dihapus.';

}else{

    $_SESSION['error'] =
        'Voucher gagal dihapus.';
}

header("Location: voucher.php");
exit;
?>