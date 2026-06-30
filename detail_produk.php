<?php
include 'includes/koneksi.php';
include 'includes/header.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM produk
WHERE id='$id'
");

$produk = mysqli_fetch_assoc($query);
?>

<div class="container mt-5">

<div class="row">

<div class="col-md-6">

<img
src="assets/images/<?= $produk['thumbnail']; ?>"
class="img-fluid rounded shadow">

</div>

<div class="col-md-6">

<h2><?= $produk['nama_produk']; ?></h2>

<h4 class="text-primary">
Rp <?= number_format($produk['harga'],0,',','.'); ?>
</h4>

<p>
<?= $produk['deskripsi']; ?>
</p>

<a href="shop.php" class="btn btn-secondary">
Kembali
</a>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>