<?php
session_start();

$notifSuccess = '';
$notifError = '';

if(isset($_SESSION['success'])){
    $notifSuccess = $_SESSION['success'];
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])){
    $notifError = $_SESSION['error'];
    unset($_SESSION['error']);
}

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';

$akses = getAkses();

cekRole('produk');
/** @var mysqli $conn */
/*
|--------------------------------------------------------------------------
| FILTER
|--------------------------------------------------------------------------
*/

$where = "WHERE 1=1";
if (!empty($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn,$_GET['keyword']);

    $where .= " AND produk.nama_produk LIKE '%$keyword%'";
}

if (!empty($_GET['kategori'])) {

    $kategori = (int)$_GET['kategori'];

    $where .= " AND produk.kategori_id = '$kategori'";
}


// PAGINATION
$batas = 10;

$halaman = isset($_GET['halaman'])
    ? (int)$_GET['halaman']
    : 1;

$mulai = ($halaman - 1) * $batas;

/*
|--------------------------------------------------------------------------
| DATA PRODUK
|--------------------------------------------------------------------------
*/

$queryTotal = mysqli_query($conn,"
    SELECT COUNT(*) AS total
    FROM produk
    LEFT JOIN kategori_produk
    ON produk.kategori_id = kategori_produk.id
    $where
");

$totalData = mysqli_fetch_assoc($queryTotal);

$totalHalaman = ceil($totalData['total'] / $batas);

$queryProduk = mysqli_query($conn,"
    SELECT
        produk.*,
        kategori_produk.nama_kategori
    FROM produk
    LEFT JOIN kategori_produk
    ON produk.kategori_id = kategori_produk.id
    $where
    ORDER BY produk.id DESC
    LIMIT $mulai, $batas
");
/*
|--------------------------------------------------------------------------
| DATA FILTER JENIS KUE
|--------------------------------------------------------------------------
*/

$queryKategori = mysqli_query($conn,"
    SELECT *
    FROM kategori_produk
    ORDER BY nama_kategori ASC
");

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Kelola Produk - NyamBakery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<!-- HEADER -->

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <h2 class="page-title mb-0">
        🍞 Kelola Produk
    </h2>

    <?php if($akses['produk_tambah'] == 1): ?>
    <a href="tambah_produk.php" class="btn-add-product">
        <i class="bi bi-plus-circle-fill"></i>
        Tambah Produk
    </a>
    <?php endif; ?>

</div>

<!-- SEARCH & FILTER -->
 <form method="GET" id="filterForm" autocomplete="off">

<div class="card-custom p-4 mb-4">
       <div class="search-filter-wrapper d-flex gap-3">

    <div class="search-box flex-grow-1">

        <i class="bi bi-search"></i>

        <input
            type="search"
            name="keyword"
            id="keyword"
            class="form-control"
            autocomplete="off"
            placeholder="Cari produk..."
            value="<?= $_GET['keyword'] ?? '' ?>">

    </div>

    <div class="kategori-box">

    <i class="bi bi-funnel"></i>

    <select
        name="kategori"
        id="kategori">

        <option value="">Semua Kategori</option>

        <?php while($k = mysqli_fetch_assoc($queryKategori)): ?>

            <option
                value="<?= $k['id']; ?>"
                <?= (isset($_GET['kategori']) && $_GET['kategori'] == $k['id']) ? 'selected' : ''; ?>>

                <?= $k['nama_kategori']; ?>

            </option>

        <?php endwhile; ?>

    </select>

</div>

</div> 
</div>
</form>


<!-- TABLE -->

<div class="card-custom p-4">

    <div class="table-responsive">

        <table class="table table-hover align-middle product-table">

            <thead>

                <tr>

                    <th width="100">Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th width="170">Harga</th>
                    <th width="100">Promo</th>
                    <th width="90">Stok</th>
                   <th width="110">Label</th>
                    <th width="190">Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php if(mysqli_num_rows($queryProduk) > 0): ?>

                <?php while($produk = mysqli_fetch_assoc($queryProduk)): ?>

                <?php

                $hargaAsli = $produk['harga'];

                $hargaDiskon = $hargaAsli;

                if($produk['diskon'] > 0){

                    $hargaDiskon =
                        $hargaAsli -
                        ($hargaAsli * $produk['diskon'] / 100);

                }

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

                <tr>

                    <!-- FOTO -->

                    <td>

                        <img
                        src="<?= $gambar; ?>"
                        class="thumbnail"
                        alt="<?= $produk['nama_produk']; ?>">

                    </td>

                    <!-- NAMA -->

                    <td>

                        <strong class="d-block">
                            <?= $produk['nama_produk']; ?>
                        </strong>

                        <small class="text-muted">
                            <?= $produk['slug']; ?>
                        </small>

                    </td>

                    <!-- KATEGORI -->

                    <td>

                        <span class="badge bg-light text-dark">

                            <?= $produk['nama_kategori'] ?? '-'; ?>

                        </span>

                    </td>

                    <!-- HARGA -->

                    <td>

                        <?php if($produk['diskon'] > 0): ?>

                            <div class="price-old">

                                Rp <?= number_format(
                                    $produk['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </div>

                            <div class="price-new">

                                Rp <?= number_format(
                                    $hargaDiskon,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </div>

                        <?php else: ?>

                            <div class="price-normal">

                                Rp <?= number_format(
                                    $produk['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </div>

                        <?php endif; ?>

                    </td>

                    <!-- PROMO -->

                    <td>

                        <?php if($produk['diskon'] > 0): ?>

                            <span class="badge bg-danger">

                                <?= $produk['diskon']; ?>%

                            </span>

                        <?php else: ?>

                            <span class="badge bg-secondary">

                                -

                            </span>

                        <?php endif; ?>

                    </td> 

                                        <!-- STOK -->

                    <td>

                        <?php if($produk['jumlah_stok'] > 10): ?>

                            <span class="badge bg-success">

                                <?= $produk['jumlah_stok']; ?>

                            </span>

                        <?php elseif($produk['jumlah_stok'] > 0): ?>

                            <span class="badge bg-warning text-dark">

                                <?= $produk['jumlah_stok']; ?>

                            </span>

                        <?php else: ?>

                            <span class="badge bg-danger">

                                Habis

                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- STATUS -->

                      <td class="fs-5">

    <?php if($produk['produk_baru'] == 1): ?>
        🆕
    <?php endif; ?>

    <?php if($produk['best_seller'] == 1): ?>
        🔥
    <?php endif; ?>

    <?php if($produk['halal'] == 'Ya'): ?>
        ✅
    <?php endif; ?>

    <?php if($produk['diarsipkan'] == 1): ?>
        📦
    <?php endif; ?>

    <?php if(
        $produk['produk_baru'] != 1 &&
        $produk['best_seller'] != 1 &&
        $produk['halal'] != 'Ya' &&
        $produk['diarsipkan'] != 1
    ): ?>

        -

    <?php endif; ?>

</td>
  
                    <!-- AKSI -->

                   <td width="150" class="text-center">

    <div class="action-group">

        <a href="view_produk.php?id=<?= $produk['id']; ?>"
           class="action-btn btn-view">
            <i class="bi bi-eye"></i>
        </a>

        <a href="edit_produk.php?id=<?= $produk['id']; ?>"
           class="action-btn btn-edit">
            <i class="bi bi-pencil"></i>
        </a>

        <a href="hapus_produk.php?id=<?= $produk['id']; ?>"
           class="action-btn btn-delete">
            <i class="bi bi-trash"></i>
        </a>

    </div>

</td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td
                    colspan="8"
                    class="text-center py-5 text-muted">

                        Tidak ada produk ditemukan.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php if($totalHalaman > 1): ?>

<div class="d-flex justify-content-center mt-4">

    <nav>

        <ul class="pagination">

            <?php for($i = 1; $i <= $totalHalaman; $i++): ?>

            <li class="page-item <?= ($i == $halaman) ? 'active' : ''; ?>">

                <a class="page-link"
                   href="?halaman=<?= $i; ?>
                   &keyword=<?= $_GET['keyword'] ?? ''; ?>
                   &kategori=<?= $_GET['kategori'] ?? ''; ?>">

                    <?= $i; ?>

                </a>

            </li>

            <?php endfor; ?>

        </ul>

    </nav>

</div>

<?php endif; ?>

<script>

const form = document.getElementById('filterForm');
const keyword = document.getElementById('keyword');
const kategori = document.getElementById('kategori');

let timer;

/* SEARCH OTOMATIS */

keyword.addEventListener('keyup', function(){

    clearTimeout(timer);

    timer = setTimeout(function(){

        form.submit();

    }, 500);
});
/* FILTER KATEGORI */
    kategori.addEventListener('change', function(){

    form.submit();
});

/* Notifikasi */
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(!empty($notifSuccess)): ?>
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: '<?= $notifSuccess; ?>',
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true
});
</script>
<?php endif; ?>

<?php if(!empty($notifError)): ?>
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: '<?= $notifError; ?>',
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true
});
</script>
<?php endif; ?>

<script>

document.querySelectorAll('.btn-hapus').forEach(button => {

    button.addEventListener('click', function(e){

        e.preventDefault();

        const url = this.href;
        const nama = this.dataset.nama;

        Swal.fire({
            title: '🗑️ Hapus Produk?',
            html: `
                <b>${nama}</b><br><br>
                Thumbnail dan seluruh galeri produk juga akan dihapus.
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#1B475D',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if(result.isConfirmed){
                window.location.href = url;
            }

        });

    });

});

</script>
</body>
</html>

