<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';
cekRole('produk_view');

/** @var mysqli $conn */

$kategori = mysqli_query($conn,"
SELECT *
FROM kategori_produk
");

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "
    SELECT
        produk.*,
        kategori_produk.nama_kategori
    FROM produk
    LEFT JOIN kategori_produk
        ON produk.kategori_id = kategori_produk.id
    WHERE produk.id = '$id'
");

$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    die("Produk tidak ditemukan");
}

$queryGaleri = mysqli_query($conn,"
    SELECT *
    FROM galeri_produk
    WHERE produk_id = '$id'
    ORDER BY id DESC
");

$gambar = "../uploads/produk/" . $produk['thumbnail'];

if (
    empty($produk['thumbnail']) ||
    !file_exists($gambar)
) {
    $gambar = "../assets/images/no-image.png";
}
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    Detail Produk - NyamBakery
</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet">

<link
    rel="stylesheet"
    href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>

        <h2 class="page-title mb-1">
            👁️ Detail Produk
        </h2>

        <p class="text-muted mb-0">
            Informasi lengkap produk NyamBakery
        </p>

    </div>

    <div class="d-flex gap-2">

        <a
            href="produk.php"
            class="btn-back">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

        <a
            href="edit_produk.php?id=<?= $produk['id']; ?>"
            class="btn-save">

            <i class="bi bi-pencil-square"></i>
            Edit Produk

        </a>

    </div>

</div>

<!-- FOTO -->

<div class="card-custom p-4 mb-4">

    <div class="text-center">

        <img
            src="<?= $gambar; ?>"
            alt="<?= $produk['nama_produk']; ?>"
            class="img-fluid rounded shadow-sm"
            style="
                max-height:450px;
                width:auto;
                object-fit:cover;
            ">

    </div>

</div>

<!-- GALERI -->

<?php if(mysqli_num_rows($queryGaleri) > 0): ?>

<div class="card-custom p-4 mb-4">

    <h5 class="fw-bold mb-3">
        🖼️ Galeri Produk
    </h5>

    <div class="row">

        <?php while($g = mysqli_fetch_assoc($queryGaleri)): ?>

        <div class="col-lg-3 col-md-4 col-6 mb-3 galeri-view">

            <img
                src="../uploads/galeri/<?= $g['gambar']; ?>"
                class="img-fluid rounded shadow-sm"
                style="
                    height:220px;
                    width:100%;
                    object-fit:cover;
                ">

        </div>

        <?php endwhile; ?>

    </div>

</div>

<?php endif; ?>

<!-- DETAIL -->

<div class="card-custom p-4 mb-4">

    <div class="row g-4">

        <div class="col-md-6">

            <h3 class="fw-bold mb-4">

                <?= $produk['nama_produk']; ?>

            </h3>

            <table class="table">

                <tr>
                    <th width="180">
                        Kategori
                    </th>
                    <td>
                        <?= $produk['nama_kategori'] ?? '-'; ?>
                    </td>
                </tr>

                <tr>
                    <th>
                        Harga
                    </th>
                    <td>
                        Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                    </td>
                </tr>

                <tr>
                    <th>
                        Diskon
                    </th>
                    <td>

                        <?php if($produk['diskon'] > 0): ?>

                            <?= $produk['diskon']; ?>%

                        <?php else: ?>

                            -

                        <?php endif; ?>

                    </td>
                </tr>

                <tr>
                    <th>
                        Berat
                    </th>
                    <td>
                        <?= $produk['berat']; ?>
                        <?= $produk['satuan_berat']; ?>
                    </td>
                </tr>

            </table>

        </div>

        <div class="col-md-6">

    <h5 class="fw-bold mb-4">
        Status Produk
    </h5>

    <div class="d-flex flex-wrap gap-2 mb-4">

        <?php $adaStatus = false; ?>

        <?php if($produk['produk_baru'] == 1): ?>
            <?php $adaStatus = true; ?>
            <span class="badge bg-primary fs-6">
                🆕 Produk Baru
            </span>
        <?php endif; ?>

        <?php if($produk['best_seller'] == 1): ?>
            <?php $adaStatus = true; ?>
            <span class="badge bg-danger fs-6">
                🔥 Best Seller
            </span>
        <?php endif; ?>

        <?php if($produk['halal'] == 'Ya'): ?>
            <?php $adaStatus = true; ?>
            <span class="badge bg-success fs-6">
                ✅ Halal
            </span>
        <?php endif; ?>

        <?php if($produk['diarsipkan'] == 1): ?>
            <?php $adaStatus = true; ?>
            <span class="badge bg-secondary fs-6">
                📦 Diarsipkan
            </span>
        <?php endif; ?>

        <?php if(!$adaStatus): ?>
            <span class="text-muted">
                Tidak ada status
            </span>
        <?php endif; ?>

    </div>

    <table class="table">

        <tr>
            <th width="120">
                📦 Stok
            </th>
            <td>
                <?= $produk['jumlah_stok']; ?>
            </td>
        </tr>

        <tr>
            <th>
                🏷 SKU
            </th>
            <td>
                <?= !empty($produk['sku']) ? $produk['sku'] : '-'; ?>
            </td>
        </tr>

    </table>

</div>

<!-- DESKRIPSI -->

<div class="card-custom p-4 mb-4">

    <h5 class="fw-bold">
        📝 Deskripsi Produk
    </h5>

    <hr>

    <?php

        $detailProduk = explode(
            "====================",
            $produk['deskripsi']
        );

        foreach($detailProduk as $detail):

        ?>

        <div class="alert alert-light border mb-3">
            <?= nl2br(trim($detail)); ?>
        </div>

    <?php endforeach; ?>

</div>
</div>

</body>
</html>
