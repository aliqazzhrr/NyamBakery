<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

$notifSuccess = $_SESSION['success'] ?? '';
$notifError   = $_SESSION['error'] ?? '';

unset($_SESSION['success']);
unset($_SESSION['error']);

/*
|--------------------------------------------------------------------------
| FILTER
|--------------------------------------------------------------------------
*/

$where = "WHERE 1=1";

$where = "WHERE 1=1";

$keyword = '';

if(isset($_GET['keyword']) && $_GET['keyword'] != ''){

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $where .= "
        AND kategori_produk.nama_kategori
        LIKE '%$keyword%'
    ";
}

/*
|--------------------------------------------------------------------------
| DATA KATEGORI
|--------------------------------------------------------------------------
*/

$queryKategori = mysqli_query($conn,"
SELECT
    kategori_produk.*,
    (
        SELECT COUNT(*)
        FROM produk
        WHERE produk.kategori_id = kategori_produk.id
    ) AS total_produk
FROM kategori_produk
$where
ORDER BY kategori_produk.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Kelola Kategori - NyamBakery</title>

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

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <h2 class="page-title mb-0">
        🏷️ Kelola Kategori
    </h2>

    <a
    href="tambah_kategori.php"
    class="btn-add-product">

        <i class="bi bi-plus-circle-fill"></i>
        Tambah Kategori

    </a>

</div>

<!-- SEARCH -->

<form
method="GET"
id="filterForm"
autocomplete="off">

<div class="card-custom p-4 mb-4">

    <div class="search-box">

        <i class="bi bi-search"></i>

        <input
        type="search"
        name="keyword"
        id="keyword"
        class="form-control"
        placeholder="Cari kategori..."
        autocomplete="off"
        value="<?= $keyword; ?>"

    </div>

</div>

</form>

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
    timer: 3000,
    timerProgressBar: true
});
</script>
<?php endif; ?>

<!-- TABLE -->

<div class="card-custom p-4">

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

    <th width="80">ID</th>
    <th width="100">Icon</th>
    <th>Nama Kategori</th>
    <th>Slug</th>
    <th>Total Produk</th>
    <th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($queryKategori) > 0): ?>

    <?php while($k = mysqli_fetch_assoc($queryKategori)): ?>

    <tr>

        <td>
            <?= $k['id']; ?>
        </td>

        <td class="fs-3">

            <?= !empty($k['icon_url'])
                ? $k['icon_url']
                : '🏷️'; ?>

        </td>

        <td>

            <strong>
                <?= $k['nama_kategori']; ?>
            </strong>

        </td>

        <td>

            <?= $k['slug']; ?>

        </td>

        <td>

            <span class="badge bg-primary">

                <?= $k['total_produk']; ?>
                Produk

            </span>

        </td>

        <td width="140">

    <div class="action-group">

        <a href="edit_kategori.php?id=<?= $k['id']; ?>"
           class="action-btn btn-edit"
           title="Edit">

            <i class="bi bi-pencil"></i>

        </a>

        <a href="hapus_kategori.php?id=<?= $k['id']; ?>"
           class="action-btn btn-delete btn-hapus"
           title="Hapus"
           data-nama="<?= $k['nama_kategori']; ?>">

            <i class="bi bi-trash"></i>

        </a>

    </div>

</td>

    </tr>

    <?php endwhile; ?>

<?php else: ?>

<tr>

    <td
    colspan="6"
    class="text-center py-4">

        Tidak ada kategori ditemukan.

    </td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

const form = document.getElementById('filterForm');
const keyword = document.getElementById('keyword');

let timer;

keyword.addEventListener('keyup', function(){

    clearTimeout(timer);

    timer = setTimeout(function(){

        form.submit();

    }, 500);

});

</script>

<?php if(!empty($notifSuccess)): ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({

    toast:true,
    position:'top-end',

    icon:'success',

    title:'<?= $notifSuccess; ?>',

    showConfirmButton:false,

    timer:2500,

    timerProgressBar:true

});

</script>

<?php endif; ?>

</body>
</html>

