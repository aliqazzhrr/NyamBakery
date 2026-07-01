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
| Validasi ID
|--------------------------------------------------------------------------
*/

if ($id <= 0) {

    $_SESSION['error'] =
        'ID produk tidak valid';

    header("Location: produk.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Ambil Data Produk
|--------------------------------------------------------------------------
*/

$queryProduk = mysqli_query($conn, "
    SELECT *
    FROM produk
    WHERE id = '$id'
");

$produk = mysqli_fetch_assoc($queryProduk);

if (!$produk) {

    $_SESSION['error'] =
        'Produk tidak ditemukan';

    header("Location: produk.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Cek Apakah Produk Sudah Pernah Dipesan
|--------------------------------------------------------------------------
|
| Aktifkan bagian ini jika tabel detail_pesanan
| memiliki kolom produk_id.
|
*/

/*
$cekPesanan = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM detail_pesanan
    WHERE produk_id = '$id'
");

$dataPesanan = mysqli_fetch_assoc($cekPesanan);

if ($dataPesanan['total'] > 0) {

    $_SESSION['error'] =
        'Produk sudah pernah dipesan dan tidak dapat dihapus';

    header("Location: produk.php");
    exit;
}
*/

/*
|--------------------------------------------------------------------------
| Hapus Thumbnail
|--------------------------------------------------------------------------
*/

if (!empty($produk['thumbnail'])) {

    $pathThumbnail =
        "../uploads/produk/" .
        $produk['thumbnail'];

    if (file_exists($pathThumbnail)) {
        unlink($pathThumbnail);
    }
}

/*
|--------------------------------------------------------------------------
| Ambil Galeri Produk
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

    if (!empty($galeri['gambar'])) {

        $pathGaleri =
            "../uploads/galeri/" .
            $galeri['gambar'];

        if (file_exists($pathGaleri)) {
            unlink($pathGaleri);
        }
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

$hapusProduk = mysqli_query($conn, "
    DELETE FROM produk
    WHERE id = '$id'
");

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

if ($hapusProduk) {

    $_SESSION['success'] =
        '🗑️ Produk berhasil dihapus';

} else {

    $_SESSION['error'] =
        'Produk gagal dihapus : ' .
        mysqli_error($conn);
}

header("Location: produk.php");
exit;