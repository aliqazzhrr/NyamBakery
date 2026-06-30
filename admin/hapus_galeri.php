<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
/** @var mysqli $conn */

$id = (int)$_GET['id'];
$produk = (int)$_GET['produk'];

$query = mysqli_query($conn,"
    SELECT *
    FROM galeri_produk
    WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);

if($data){

    $file =
    "../uploads/galeri/" .
    $data['gambar'];

    if(file_exists($file)){
        unlink($file);
    }

    mysqli_query($conn,"
        DELETE FROM galeri_produk
        WHERE id='$id'
    ");

    $_SESSION['success'] =
    'Foto galeri berhasil dihapus';
}

header(
"Location: edit_produk.php?id=".$produk
);

exit;