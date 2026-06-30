<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';
cekRole('produk_hapus');

/** @var mysqli $conn */

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

/*
|--------------------------------------------------------------------------
| Cek Produk
|--------------------------------------------------------------------------
*/

$queryProduk = mysqli_query($conn, "
    SELECT *
    FROM produk
    WHERE id = '$id'
");

$produk = mysqli_fetch_assoc($queryProduk);

if (!$produk) {

    $_SESSION['error'] = 'Produk tidak ditemukan';

    header("Location: produk.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Hapus Thumbnail
|--------------------------------------------------------------------------
*/

if (!empty($produk['thumbnail'])) {

    $thumbnail =
        "../uploads/produk/" .
        $produk['thumbnail'];

    if (file_exists($thumbnail)) {
        unlink($thumbnail);
    }
}

/*
|--------------------------------------------------------------------------
| Ambil Galeri
|--------------------------------------------------------------------------
*/

$queryGaleri = mysqli_query($conn, "
    SELECT *
    FROM galeri_produk
    WHERE produk_id = '$id'
");

/*
|--------------------------------------------------------------------------
| Hapus File Galeri
|--------------------------------------------------------------------------
*/

while ($galeri = mysqli_fetch_assoc($queryGaleri)) {

    $gambar =
        "../uploads/galeri/" .
        $galeri['gambar'];

    if (file_exists($gambar)) {
        unlink($gambar);
    }
}

/*
|--------------------------------------------------------------------------
| Hapus Data Galeri
|--------------------------------------------------------------------------
*/

mysqli_query($conn, "
    DELETE FROM galeri_produk
    WHERE produk_id = '$id'
");

/*
|--------------------------------------------------------------------------
| Hapus Produk
|--------------------------------------------------------------------------
*/

$hapus = mysqli_query($conn, "
    DELETE FROM produk
    WHERE id = '$id'
");

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

if ($hapus) {

    $_SESSION['success'] =
        '🗑️ Produk berhasil dihapus';

} else {

    $_SESSION['error'] =
        'Produk gagal dihapus';
}

header("Location: produk.php");
exit;
?>f