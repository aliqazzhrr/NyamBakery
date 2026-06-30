```php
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

$where = "WHERE 1=1";

if(isset($_GET['keyword']) && $_GET['keyword'] != ''){

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $where .= "
        AND (
            kode LIKE '%$keyword%'
            OR nama_voucher LIKE '%$keyword%'
        )
    ";
}

$queryVoucher = mysqli_query($conn,"
    SELECT *
    FROM voucher
    $where
    ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Voucher - NyamBakery</title>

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
<?php if(isset($_SESSION['success'])): ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({

    toast:true,
    position:'top-end',
    icon:'success',
    title:'<?= $_SESSION['success']; ?>',
    showConfirmButton:false,
    timer:2500

});

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>


<?php if(isset($_SESSION['error'])): ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({

    toast:true,
    position:'top-end',
    icon:'error',
    title:'<?= $_SESSION['error']; ?>',
    showConfirmButton:false,
    timer:2500

});

</script>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title">
        <i class="bi bi-ticket-perforated"></i>
        Data Voucher
    </h2>

    <a
    href="tambah_voucher.php"
    class="btn-add-product">

        <i class="bi bi-plus-circle"></i>
        Tambah Voucher

    </a>

</div>

<form method="GET">

<div class="card-custom p-4 mb-4">

    <div class="search-box">

        <i class="bi bi-search"></i>

        <input
        type="text"
        name="keyword"
        class="form-control"
        placeholder="Cari voucher..."
        value="<?= $keyword; ?>">

    </div>

</div>

</form>

<div class="card-custom p-4">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

    <th>Kode</th>
    <th>Nama Voucher</th>
    <th>Diskon</th>
    <th>Minimal Belanja</th>
    <th>Periode</th>
    <th>Status</th>
    <th width="150">Aksi</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($queryVoucher) > 0): ?>

    <?php while($v = mysqli_fetch_assoc($queryVoucher)): ?>

    <tr>

        <td>

            <strong>
                <?= $v['kode']; ?>
            </strong>

        </td>

        <td>

            <?= $v['nama_voucher']; ?>

        </td>

        <td>

            <?php if($v['tipe_diskon'] == 'persen'): ?>

                <span class="badge bg-danger">

                    <?= $v['nilai_diskon']; ?>%

                </span>

            <?php else: ?>

                <span class="badge bg-success">

                    Rp <?= number_format(
                        $v['nilai_diskon'],
                        0,
                        ',',
                        '.'
                    ); ?>

                </span>

            <?php endif; ?>

        </td>

        <td>

            Rp <?= number_format(
                $v['minimal_belanja'],
                0,
                ',',
                '.'
            ); ?>

        </td>

        <td>

            <small>

                <?= date(
                    'd M Y',
                    strtotime($v['tanggal_mulai'])
                ); ?>

                <br>

                s/d

                <br>

                <?= date(
                    'd M Y',
                    strtotime($v['tanggal_selesai'])
                ); ?>

            </small>

        </td>

        <td>

            <?php if($v['aktif'] == 1): ?>

                <span class="badge bg-success">

                    Aktif

                </span>

            <?php else: ?>

                <span class="badge bg-secondary">

                    Nonaktif

                </span>

            <?php endif; ?>

        </td>

        <td>

            <div class="action-group">

                <a
                href="edit_voucher.php?id=<?= $v['id']; ?>"
                class="action-btn btn-edit"
                title="Edit">

                    <i class="bi bi-pencil"></i>

                </a>

                <a
href="hapus_voucher.php?id=<?= $v['id']; ?>"
class="action-btn btn-delete btn-hapus"
data-nama="<?= $v['nama_voucher']; ?>">
                title="Hapus">

                    <i class="bi bi-trash"></i>

                </a>

            </div>

        </td>

    </tr>

    <?php endwhile; ?>

<?php else: ?>

<tr>

    <td
    colspan="7"
    class="text-center py-5">

        Tidak ada data voucher.

    </td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>