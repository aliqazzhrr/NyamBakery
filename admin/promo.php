<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';

/** @var mysqli $conn */

cekRole('promo');

$keyword = '';

$where = '';

if(!empty($_GET['keyword'])){

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $where = "
        AND produk.nama_produk
        LIKE '%$keyword%'
    ";
}

$query = mysqli_query($conn,"
    SELECT
        produk.*,
        kategori_produk.nama_kategori
    FROM produk
    LEFT JOIN kategori_produk
    ON produk.kategori_id = kategori_produk.id
    WHERE produk.diskon > 0
    $where
    ORDER BY produk.diskon DESC
");
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Data Promo</title>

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

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">


<h2 class="page-title mb-0">
    <i class="bi bi-percent"></i>
    Data Promo
</h2>


</div>

<form method="GET" id="filterForm">

<div class="card-custom p-4 mb-4">


<div class="search-box">

    <i class="bi bi-search"></i>

    <input
    type="search"
    name="keyword"
    id="keyword"
    class="form-control"
    placeholder="Cari produk promo..."
    value="<?= $keyword; ?>">

</div>


</div>

</form>

<div class="card-custom p-4">

<div class="table-responsive">

<table class="table align-middle product-table">

<thead>

<tr>


<th width="100">
    Foto
</th>

<th>
    Produk
</th>

<th>
    Kategori
</th>

<th>
    Harga
</th>

<th>
    Diskon
</th>

<th>
    Harga Promo
</th>

<th width="120">
    Status
</th>

<th width="120">
    Aksi
</th>


</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($query) > 0): ?>


<?php while($p = mysqli_fetch_assoc($query)): ?>

<?php

$gambar =
    "../uploads/produk/" .
    $p['thumbnail'];

if(
    empty($p['thumbnail']) ||
    !file_exists($gambar)
){
    $gambar =
        "../assets/images/no-image.png";
}

$hargaPromo =
    $p['harga'] -
    ($p['harga'] * $p['diskon'] / 100);

?>

<tr>

    <td>

        <img
        src="<?= $gambar; ?>"
        width="70"
        class="rounded shadow-sm">

    </td>

    <td>

        <strong>

            <?= $p['nama_produk']; ?>

        </strong>

        <br>

        <small class="text-muted">

            <?= $p['slug']; ?>

        </small>

    </td>

    <td>

        <span class="badge bg-light text-dark">

            <?= $p['nama_kategori']; ?>

        </span>

    </td>

    <td>

        <span class="text-decoration-line-through text-muted">

            Rp <?= number_format(
                $p['harga'],
                0,
                ',',
                '.'
            ); ?>

        </span>

    </td>

    <td>

        <span class="badge bg-danger">

            <?= $p['diskon']; ?>%

        </span>

    </td>

    <td>

        <strong class="text-danger">

            Rp <?= number_format(
                $hargaPromo,
                0,
                ',',
                '.'
            ); ?>

        </strong>

    </td>

    <td>

        <span class="badge bg-success">

            Aktif

        </span>

    </td>

    <td>

        <div class="action-group">

            <a
            href="view_produk.php?id=<?= $p['id']; ?>"
            class="action-btn btn-view">

                <i class="bi bi-eye"></i>

            </a>

            <a
            href="edit_produk.php?id=<?= $p['id']; ?>"
            class="action-btn btn-edit">

                <i class="bi bi-pencil"></i>

            </a>

        </div>

    </td>

</tr>

<?php endwhile; ?>


<?php else: ?>

<tr>


<td
colspan="8"
class="text-center py-5">

    <i class="bi bi-percent fs-1"></i>

    <br><br>

    Belum ada produk yang sedang diskon.

</td>


</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<script>

const form =
    document.getElementById(
        'filterForm'
    );

const keyword =
    document.getElementById(
        'keyword'
    );

let timer;

keyword.addEventListener(
    'keyup',
    function(){

        clearTimeout(timer);

        timer = setTimeout(
            function(){

                form.submit();

            },
            500
        );

    }
);

</script>

</body>
</html>
