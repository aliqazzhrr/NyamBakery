<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
/** @var mysqli $conn */

$where = "WHERE 1=1";

if(!empty($_GET['keyword'])){

    $keyword = mysqli_real_escape_string($conn,$_GET['keyword']);

    $where .= " AND nama_kategori LIKE '%$keyword%'";
}

$queryKategori = mysqli_query($conn,"
SELECT
    kategori_produk.*,
    (
        SELECT COUNT(*)
        FROM produk
        WHERE produk.kategori_id = kategori_produk.id
    ) as total_produk
FROM kategori_produk
$where
ORDER BY id DESC
");
?>

//HEADER
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">
        🏷️ Kelola Kategori
    </h2>
    <a href="tambah_kategori.php" class="btn-add-product">
        <i class="bi bi-plus-circle-fill"></i>
        Tambah Kategori
    </a>
</div>

//SEARCH
<form method="GET" id="filterForm">
<div class="card-custom p-4 mb-4">
    <div class="search-box">
        <i class="bi bi-search"></i>
        <input
        type="search"
        name="keyword"
        id="keyword"
        class="form-control"
        placeholder="Cari kategori..."
        value="<?= $_GET['keyword'] ?? '' ?>">
    </div>
</div>
</form>

//TABLE
<div class="card-custom p-4">
<div class="table-responsive">
<table class="table align-middle">
<thead>
<tr>
<th>ID</th>
<th>Nama Kategori</th>
<th>Slug</th>
<th>Total Produk</th>
<th width="180">Aksi</th>
</tr>
</thead>

<tbody>
<?php while($k = mysqli_fetch_assoc($queryKategori)): ?>
<tr>
<td><?= $k['id']; ?></td>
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
    <?= $k['total_produk']; ?> Produk
</span>
</td>

<td>
<a
href="edit_kategori.php?id=<?= $k['id']; ?>"
class="action-btn btn-edit">

<i class="bi bi-pencil"></i>
</a>

<a
href="hapus_kategori.php?id=<?= $k['id']; ?>"
class="action-btn btn-delete"
onclick="return confirm('Hapus kategori ini?')">

<i class="bi bi-trash"></i>
</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

//SEARCH OTOMATIS 
<script>

const form = document.getElementById('filterForm');
const keyword = document.getElementById('keyword');

let timer;
keyword.addEventListener('keyup',function(){
    clearTimeout(timer);
    timer = setTimeout(function(){

        form.submit();

    },500);
});
</script>