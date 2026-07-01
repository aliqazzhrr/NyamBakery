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

    <title>Detail Produk - NyamBakery</title>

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

        <div class="d-flex gap-3">

            <a href="produk.php" class="btn-batal">
                <i class="bi bi-arrow-left-circle"></i>
                Kembali
            </a>

            <a
                href="edit_produk.php?id=<?= $produk['id']; ?>"
                class="btn-simpan">

                <i class="bi bi-pencil-square"></i>
                Edit Produk
            </a>

        </div>

    </div>

    <!-- FOTO PRODUK -->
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

            <div class="col-lg-3 col-md-4 col-6 mb-3">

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

    <!-- DETAIL PRODUK -->
   <!-- INFORMASI PRODUK -->

<!-- INFORMASI PRODUK -->

<div class="card-custom p-4 mb-4">

    <div class="row g-4">

        <!-- INFORMASI -->
        <div class="col-lg-7">

            <h2 class="product-title">
                <?= $produk['nama_produk']; ?>
            </h2>

            <div class="info-box">
                <div class="info-label">
                    🍪 Kategori
                </div>

                <div class="info-value">
                    <?= $produk['nama_kategori']; ?>
                </div>
            </div>

            <div class="info-box">
                <div class="info-label">
                    💰 Harga
                </div>

                <div class="info-value price-text">
                    Rp <?= number_format($produk['harga'],0,',','.'); ?>
                </div>
            </div>

            <div class="info-box">
                <div class="info-label">
                    🎁 Diskon
                </div>

                <div class="info-value">
                    <?= $produk['diskon'] > 0
                        ? $produk['diskon'].'%'
                        : '-'; ?>
                </div>
            </div>

            <div class="info-box">
                <div class="info-label">
                    ⚖️ Berat Produk
                </div>

                <div class="info-value">
                    <?= $produk['berat']; ?>
                    <?= $produk['satuan_berat']; ?>
                </div>
            </div>

        </div>

        <!-- STATUS -->
        <div class="col-lg-5">

            <h4 class="status-title">
                Status Produk
            </h4>

            <div class="d-flex flex-wrap gap-2 mb-4">

                <?php if($produk['produk_baru']==1): ?>
                    <span class="badge bg-primary fs-6">
                        🆕 Produk Baru
                    </span>
                <?php endif; ?>

                <?php if($produk['best_seller']==1): ?>
                    <span class="badge bg-danger fs-6">
                        🔥 Best Seller
                    </span>
                <?php endif; ?>

                <?php if($produk['halal']=='Ya'): ?>
                    <span class="badge bg-success fs-6">
                        ✅ Halal
                    </span>
                <?php endif; ?>

                <?php if($produk['diarsipkan']==1): ?>
                    <span class="badge bg-secondary fs-6">
                        📦 Diarsipkan
                    </span>
                <?php endif; ?>

            </div>

            <div class="status-card">
                <small>📦 Stok Produk</small>

                <strong>
                    <?= $produk['jumlah_stok']; ?>
                </strong>
            </div>

            <div class="status-card">
                <small>🏷 SKU Produk</small>

                <strong>
                    <?= !empty($produk['sku'])
                        ? $produk['sku']
                        : '-'; ?>
                </strong>
            </div>

        </div>

    </div>

</div>

<!-- DESKRIPSI -->

<div class="card-custom p-4 mb-4">

    <h4 class="status-title">
        📝 Deskripsi Produk
    </h4>

    <?php

    $detailProduk = explode(
        "====================",
        $produk['deskripsi']
    );

    foreach($detailProduk as $detail):

    ?>

        <div class="info-box">
            <div class="info-value"
                 style="
                    font-size:16px;
                    font-weight:500;
                    line-height:1.8;
                 ">
                <?= nl2br(trim($detail)); ?>
            </div>
        </div>

    <?php endforeach; ?>

</div>

</body>
</html>