<?php
include 'includes/header.php';
?>
<?php

include 'includes/koneksi.php';

$unggulan = mysqli_query($conn,"
SELECT *
FROM produk
WHERE best_seller = 1
AND diarsipkan = 0
ORDER BY total_terjual DESC
LIMIT 10
");

$terbaru = mysqli_query($conn,"
SELECT *
FROM produk
WHERE produk_baru = 1
AND diarsipkan = 0
ORDER BY created_at DESC
LIMIT 6
");

$promo = mysqli_query($conn,"
SELECT *
FROM promo
WHERE aktif = 1
AND status = 'Aktif'
ORDER BY urutan ASC
LIMIT 5
");

?>
<section class="container my-5">

<div class="hero-section">

    <div class="text-center">

        <h1 class="hero-title">
            Freshly Baked Every Day 🍞
        </h1>

        <p class="hero-subtitle mt-3">
            Nikmati cookies, cake, dan pastry premium
            yang dibuat setiap hari.
        </p>

    </div>

    <!-- SEARCH -->

    <div class="row justify-content-center mt-5">

        <div class="col-lg-8">

            <div class="d-flex gap-3">

                <div class="search-box flex-grow-1">

                    <i class="bi bi-search"></i>

                    <input
                    type="text"
                    class="form-control"
                    placeholder="Cari produk favoritmu...">

                </div>

                <button class="filter-btn">

                    <i class="bi bi-funnel-fill"></i>

                </button>

            </div>

        </div>

    </div>

    <!-- FILTER KATEGORI -->

    <div class="text-center mt-4">

        <button class="category-pill active">
            Semua
        </button>

        <button class="category-pill">
            Cookies
        </button>

        <button class="category-pill">
            Cake
        </button>

        <button class="category-pill">
            Pastry
        </button>

    </div>

    <!-- FILTER DETAIL -->

    <div class="row mt-4 justify-content-center">

        <div class="col-md-3">

            <input
            type="number"
            class="form-control"
            placeholder="Harga Min">

        </div>

        <div class="col-md-3">

            <input
            type="number"
            class="form-control"
            placeholder="Harga Max">

        </div>

        <div class="col-md-2">

            <button class="btn btn-outline-secondary w-100">

                <i class="bi bi-arrow-clockwise"></i>
                Reset

            </button>

        </div>

    </div>

    <!-- KEUNGGULAN -->

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-5">

        <div class="feature-badge">
            ⭐ Bahan Berkualitas
        </div>

        <div class="feature-badge">
            💰 Harga Terjangkau
        </div>

        <div class="feature-badge">
            🚚 Pengiriman Cepat
        </div>

    </div>

</div>

<section class="container my-5">

<?php if(mysqli_num_rows($promo) > 0): ?>

<section class="container my-5">

    <h2 class="section-title mb-4">
        🎉 Promo Spesial
    </h2>

    <div class="promo-slider">

        <?php while($pr = mysqli_fetch_assoc($promo)): ?>

            <?php

            $banner = "uploads/promo/" . $pr['gambar'];

            if(
                empty($pr['gambar']) ||
                !file_exists($banner)
            ){
                $banner = "uploads/promo/no-banner.jpg";
            }

            ?>

            <div class="promo-card">

                <img
                src="<?= $banner; ?>"
                alt="<?= $pr['judul']; ?>">

                <div class="promo-overlay">

                    <h3>
                        <?= $pr['judul']; ?>
                    </h3>

                    <p>
                        <?= $pr['deskripsi']; ?>
                    </p>

                    <small>
                        <?= date(
                            'd M Y',
                            strtotime($pr['tanggal_mulai'])
                        ); ?>

                        -

                        <?= date(
                            'd M Y',
                            strtotime($pr['tanggal_selesai'])
                        ); ?>
                    </small>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

</section>

<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="section-title">

        ⭐ Produk Unggulan

    </h2>

    <a href="produk.php"
    class="text-decoration-none fw-bold">

        Lihat Semua →

    </a>

</div>

<div class="slider-wrapper">

    <div class="product-slider">

        <?php while($p = mysqli_fetch_assoc($unggulan)): ?>

            <?php

            $gambar =
            "uploads/produk/".$p['thumbnail'];

            if(!file_exists($gambar)){
                $gambar =
                "assets/images/".$p['thumbnail'];
            }

            ?>

            <div class="product-card">

                <img
                src="<?= $gambar; ?>"
                alt="<?= $p['nama_produk']; ?>">

                <div class="product-body">

                    <span class="badge-best">

                        🔥 Terlaris

                    </span>

                    <h5 class="mt-3">

                        <?= $p['nama_produk']; ?>

                    </h5>

                    <div class="rating">

                        ⭐ <?= $p['rating']; ?>

                    </div>

                    <div class="price mt-2">

                        Rp <?= number_format($p['harga'],0,',','.'); ?>

                    </div>

                    <a
                    href="detail_produk.php?id=<?= $p['id']; ?>"
                    class="btn btn-detail mt-3">

                        Detail Produk

                    </a>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

</div>
</section>
</section>

<section class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="section-title">
            🆕 Baru Ditambahkan
        </h2>

        <a href="produk.php" class="lihat-semua">
            Lihat Semua →
        </a>

    </div>

    <div class="slider-wrapper">

        <div class="product-slider">

            <?php while($p = mysqli_fetch_assoc($terbaru)): ?>

               <?php

                       $gambar = "uploads/produk/".$p['thumbnail'];

                        if(
                            empty($p['thumbnail']) ||
                            !file_exists($gambar)
                        ){
                            $gambar = "uploads/produk/no-image.jpg";
                        }
                ?>

                <div class="product-card">

                    <img
                    src="<?= $gambar; ?>"
                    alt="<?= $p['nama_produk']; ?>">

                    <div class="product-body">

                        <span class="badge-new">
                            Baru
                        </span>

                        <h5 class="mt-3">
                            <?= $p['nama_produk']; ?>
                        </h5>

                        <div class="rating">
                            ⭐ <?= $p['rating']; ?>
                        </div>

                        <div class="price">
                            Rp <?= number_format($p['harga'],0,',','.'); ?>
                        </div>

                        <div class="small text-muted mb-3">
                            Stok : <?= $p['jumlah_stok']; ?>
                        </div>

                        <a
                        href="detail_produk.php?id=<?= $p['id']; ?>"
                        class="btn-detail">

                            Detail Produk

                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    </div>

</section>
<?php
include 'includes/footer.php';
?>