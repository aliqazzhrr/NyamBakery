<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
/** @var mysqli $conn */

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"
    SELECT *
    FROM produk
    WHERE id='$id'
");

$produk = mysqli_fetch_assoc($query);

if($produk){

    $file =
    "../uploads/produk/" .
    $produk['thumbnail'];

    if(
        !empty($produk['thumbnail']) &&
        file_exists($file)
    ){
        unlink($file);
    }

    mysqli_query($conn,"
        UPDATE produk
        SET thumbnail=''
        WHERE id='$id'
    ");
}

$_SESSION['success'] =
'Thumbnail berhasil dihapus';

header(
"Location: edit_produk.php?id=".$id
);

exit;