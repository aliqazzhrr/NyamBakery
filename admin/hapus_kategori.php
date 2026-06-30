<?php
session_start();

require_once '../includes/koneksi.php';
/** @var mysqli $conn */

$id = (int)$_GET['id'];

$cekProduk = mysqli_query($conn,"
SELECT *
FROM produk
WHERE kategori_id='$id'
");

if(mysqli_num_rows($cekProduk) > 0){

    $_SESSION['error'] =
    'Kategori tidak dapat dihapus karena masih digunakan produk';

}else{

    mysqli_query($conn,"
    DELETE FROM kategori_produk
    WHERE id='$id'
    ");

    $_SESSION['success'] =
    'Kategori berhasil dihapus';
}

header("Location: kategori.php");
exit;