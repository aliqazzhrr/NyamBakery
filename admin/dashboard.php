<?php
session_start();

$loginSuccess = '';

if(isset($_SESSION['login_success'])){
    $loginSuccess = $_SESSION['login_success'];
    unset($_SESSION['login_success']);
}

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$total_produk = mysqli_num_rows(
    mysqli_query($conn,"
    SELECT id
    FROM produk
")
);

$total_kategori = mysqli_num_rows(
    mysqli_query($conn,"
    SELECT id
    FROM kategori_produk
")
);

$total_stok_menipis = mysqli_num_rows(
    mysqli_query($conn,"
    SELECT id
    FROM produk
    WHERE jumlah_stok < 5
")
);

$total_cabang = mysqli_num_rows(
    mysqli_query($conn,"
    SELECT id
    FROM cabang_toko
"));
/*
|--------------------------------------------------------------------------
| STOK MENIPIS
|--------------------------------------------------------------------------
*/

$stokMenipis = mysqli_query($conn,"
    SELECT
        produk.*,
        kategori_produk.nama_kategori
    FROM produk
    LEFT JOIN kategori_produk
        ON produk.kategori_id = kategori_produk.id
    WHERE produk.jumlah_stok < 5
    ORDER BY produk.jumlah_stok ASC
");

/*
|--------------------------------------------------------------------------
| PRODUK TERBARU
|--------------------------------------------------------------------------
*/

$produkBaru = mysqli_query($conn,"
    SELECT
        produk.*,
        kategori_produk.nama_kategori
    FROM produk
    LEFT JOIN kategori_produk
        ON produk.kategori_id = kategori_produk.id
    ORDER BY produk.id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Dashboard Admin</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link
rel="stylesheet"
href="../assets/css/style.css">

<style>

/* =====================================
   DASHBOARD CARD
===================================== */

.dashboard-card{

    border:none;

    border-radius:25px;

    background:var(--card);

    box-shadow:var(--shadow);

    overflow:hidden;

    transition:
    transform .3s ease,
    box-shadow .3s ease;

    animation:fadeUp .5s ease;

}

.dashboard-card:hover{

    transform:translateY(-8px);

    box-shadow:
    0 20px 40px rgba(54,36,23,.12);

}

.dashboard-card .card-body{

    padding:30px;

}

.dashboard-card h2{

    font-size:34px;

    font-weight:700;

    color:var(--primary);

}

/* =====================================
   ICON
===================================== */

.dashboard-icon{

    width:65px;

    height:65px;

    border-radius:18px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:28px;

    background:var(--accent);

    color:var(--primary);

    transition:.3s;

}

.dashboard-card:hover .dashboard-icon{

    transform:
    rotate(8deg)
    scale(1.08);

}

/* =====================================
   QUICK ACTION
===================================== */

.quick-action{

    display:flex;

    flex-direction:column;

    align-items:center;

    justify-content:center;

    gap:12px;

    padding:28px;

    border-radius:22px;

    background:var(--card);

    box-shadow:var(--shadow);

    text-decoration:none;

    color:var(--primary);

    transition:.3s;

}

.quick-action:hover{

    transform:
    translateY(-8px);

    background:var(--accent);

    color:var(--primary);

    box-shadow:
    0 20px 40px rgba(54,36,23,.12);

}

.quick-action i{

    font-size:30px;

}

/* =====================================
   LIST PRODUK
===================================== */

.produk-mini{

    display:flex;

    align-items:center;

    gap:15px;

    padding:15px;

    border-radius:18px;

    transition:.3s;

    cursor:pointer;

    margin-bottom:10px;

}

.produk-mini:hover{

    background:var(--accent-soft);

    transform:translateX(8px);

}

.produk-mini img{

    width:65px;

    height:65px;

    object-fit:cover;

    border-radius:16px;

    box-shadow:
    0 5px 15px rgba(0,0,0,.1);

}

/* =====================================
   BADGE STOK
===================================== */

.stok-danger{

    background:#FDECEC;

    color:#C65D5D;

    padding:6px 14px;

    border-radius:30px;

    font-size:12px;

    font-weight:600;

}

.stok-warning{

    background:#FFF3D6;

    color:#B7791F;

    padding:6px 14px;

    border-radius:30px;

    font-size:12px;

    font-weight:600;

}

/* =====================================
   BADGE BARU
===================================== */

.badge-new{

    background:var(--accent);

    color:var(--primary);

    padding:6px 14px;

    border-radius:30px;

    font-size:12px;

    font-weight:600;

}

/* =====================================
   TITLE
===================================== */

.dashboard-section-title{

    font-size:22px;

    font-weight:700;

    color:var(--primary);

}

/* =====================================
   ANIMATION
===================================== */

@keyframes fadeUp{

    from{

        opacity:0;

        transform:translateY(20px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width:768px){
    .dashboard-card h2{
        font-size:28px;
    }

    .dashboard-icon{
        width:55px;
        height:55px;
        font-size:24px;
    }

    .quick-action{
        padding:20px;
    }

}

</style>
</head>
<body>

<?php include 'sidebar.php'; ?>


<div class="main-content">

<div class="container-fluid">

<!-- HEADER -->

<div class="mb-4">

    <h2 class="page-title mb-1">
        👋 Selamat Datang,
        <?= $_SESSION['admin']; ?>
    </h2>

    <p class="text-muted">
        Kelola produk dan pantau stok NyamBakery hari ini.
    </p>

</div>

<!-- STATISTIK -->

<div class="row">

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card dashboard-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <small class="text-muted">Total Produk</small>
                    <h2><?= $total_produk; ?></h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card dashboard-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <small class="text-muted">Kategori</small>
                    <h2><?= $total_kategori; ?></h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-grid"></i>
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card dashboard-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <small class="text-muted">Cabang Aktif</small>
                    <h2><?= $total_cabang; ?></h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-shop"></i>
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card dashboard-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <small class="text-muted">Stok Menipis</small>
                    <h2 class="text-danger">
                        <?= $total_stok_menipis; ?>
                    </h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- QUICK ACTION -->

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <a href="tambah_produk.php" class="quick-action">
            <i class="bi bi-plus-circle"></i>
            <span>Tambah Produk</span>
        </a>
    </div>

    <div class="col-md-3">
        <a href="produk.php" class="quick-action">
            <i class="bi bi-box"></i>
            <span>Kelola Produk</span>
        </a>
    </div>

    <div class="col-md-3">
        <a href="promo.php" class="quick-action">
            <i class="bi bi-percent"></i>
            <span>Tambah Promo</span>
        </a>
    </div>

    <div class="col-md-3">
        <a href="kategori.php" class="quick-action">
            <i class="bi bi-grid"></i>
            <span>Kategori</span>
        </a>
    </div>

</div>

<!-- KONTEN -->

<div class="row">

    <div class="col-lg-6 mb-4">

        <div class="card card-custom h-100">

            <div class="card-body">

                <h5 class="dashboard-section-title mb-4">
                    ⚠ Produk Stok Menipis
                </h5>

                <?php if(mysqli_num_rows($stokMenipis) > 0): ?>

                    <?php while($stok = mysqli_fetch_assoc($stokMenipis)): ?>

                        <?php

                        $gambar =
                        "../uploads/produk/" .
                        $stok['thumbnail'];

                        if(
                            empty($stok['thumbnail']) ||
                            !file_exists($gambar)
                        ){
                            $gambar =
                            "../assets/images/no-image.png";
                        }

                        ?>

                        <div class="produk-mini">

                            <img src="<?= $gambar; ?>">

                            <div class="flex-grow-1">

                                <h6 class="mb-1 fw-bold">
                                    <?= $stok['nama_produk']; ?>
                                </h6>

                                <small class="text-muted d-block">
                                    <?= $stok['nama_kategori']; ?>
                                </small>

                                <?php if($stok['jumlah_stok'] <= 2): ?>

                                    <span class="badge stok-danger">
                                        🔴 Sisa <?= $stok['jumlah_stok']; ?> stok
                                    </span>

                                <?php else: ?>

                                    <span class="badge stok-warning">
                                        🟠 Sisa <?= $stok['jumlah_stok']; ?> stok
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="alert alert-success">
                        Semua stok aman.
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <div class="col-lg-6 mb-4">

        <div class="card card-custom h-100">

            <div class="card-body">

                <h5 class="dashboard-section-title mb-4">
                    🆕 Produk Terbaru
                </h5>

                <?php while($produk = mysqli_fetch_assoc($produkBaru)): ?>

                    <?php

                    $gambar =
                    "../uploads/produk/" .
                    $produk['thumbnail'];

                    if(
                        empty($produk['thumbnail']) ||
                        !file_exists($gambar)
                    ){
                        $gambar =
                        "../assets/images/no-image.png";
                    }

                    ?>

                    <div class="produk-mini">

                        <img src="<?= $gambar; ?>">

                        <div class="flex-grow-1">

                            <h6 class="fw-bold mb-1">
                                <?= $produk['nama_produk']; ?>
                            </h6>

                            <small class="text-muted d-block">
                                <?= $produk['nama_kategori']; ?>
                            </small>

                            <span class="badge badge-new mt-2">
                                Produk Baru
                            </span>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

    </div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if($loginSuccess): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Login Berhasil',
    text: '<?= $loginSuccess ?>',
    confirmButtonColor: '#1B475D',
    timer: 1800,
    showConfirmButton: false
});
</script>
<?php endif; ?>

</body>
</html>