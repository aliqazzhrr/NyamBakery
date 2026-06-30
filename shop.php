<?php
include 'includes/koneksi.php';
include 'includes/header.php';

$query = mysqli_query($conn,"
SELECT *
FROM produk
WHERE status_produk='aktif'
");
?>

<div class="container mt-5">

<h2 class="mb-4">Produk NyamBakery</h2>

<div class="row">

<?php while($p = mysqli_fetch_assoc($query)) : ?>

<div class="col-md-4 mb-4">

<div class="card h-100 shadow-sm">

<img
src="assets/images/<?= $p['thumbnail']; ?>"
class="card-img-top"
style="height:250px;object-fit:cover;">

<div class="card-body">

<h5><?= $p['nama_produk']; ?></h5>

<p>
Rp <?= number_format($p['harga'],0,',','.'); ?>
</p>

<a
href="detail_produk.php?id=<?= $p['id']; ?>"
class="btn btn-primary">

Lihat Detail

</a>

</div>

</div>

</div>

<?php endwhile; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>