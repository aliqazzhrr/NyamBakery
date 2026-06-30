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

$id = (int)($_GET['id'] ?? 0);

$query = mysqli_query($conn,"
    SELECT *
    FROM voucher
    WHERE id='$id'
    LIMIT 1
");

$voucher = mysqli_fetch_assoc($query);

if(!$voucher){
    header("Location: voucher.php");
    exit;
}

$error = '';

if(isset($_POST['simpan'])){

    $kode = strtoupper(
        mysqli_real_escape_string(
            $conn,
            trim($_POST['kode'])
        )
    );

    $nama_voucher =
        mysqli_real_escape_string(
            $conn,
            trim($_POST['nama_voucher'])
        );

    $tipe_diskon =
        $_POST['tipe_diskon'];

    $nilai_diskon =
        (float)$_POST['nilai_diskon'];

    $minimal_belanja =
        (float)$_POST['minimal_belanja'];

    $tanggal_mulai =
        $_POST['tanggal_mulai'];

    $tanggal_selesai =
        $_POST['tanggal_selesai'];

    $aktif =
        isset($_POST['aktif']) ? 1 : 0;

    $cek = mysqli_query($conn,"
        SELECT id
        FROM voucher
        WHERE kode='$kode'
        AND id != '$id'
    ");

    if(mysqli_num_rows($cek) > 0){

        $error =
            "Kode voucher sudah digunakan.";

    }elseif($tanggal_selesai < $tanggal_mulai){

        $error =
            "Tanggal selesai tidak valid.";

    }else{

        mysqli_query($conn,"
            UPDATE voucher SET
                kode='$kode',
                nama_voucher='$nama_voucher',
                tipe_diskon='$tipe_diskon',
                nilai_diskon='$nilai_diskon',
                minimal_belanja='$minimal_belanja',
                tanggal_mulai='$tanggal_mulai',
                tanggal_selesai='$tanggal_selesai',
                aktif='$aktif'
            WHERE id='$id'
        ");

        $_SESSION['success'] =
            "Voucher berhasil diperbarui.";

        header("Location: voucher.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Edit Voucher</title>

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

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title">
        <i class="bi bi-pencil-square"></i>
        Edit Voucher
    </h2>

</div>

<?php if($error != ''): ?>

<div class="alert alert-danger">

    <?= $error; ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="card-custom p-4 mb-4">

<h5 class="mb-4">

    Informasi Voucher

</h5>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
    Kode Voucher
</label>

<input
type="text"
name="kode"
class="form-control"
value="<?= $voucher['kode']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
    Nama Voucher
</label>

<input
type="text"
name="nama_voucher"
class="form-control"
value="<?= $voucher['nama_voucher']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
    Tipe Diskon
</label>

<select
name="tipe_diskon"
class="form-select">

    <option
    value="persen"
    <?= $voucher['tipe_diskon'] == 'persen'
        ? 'selected'
        : ''; ?>>

        Persen (%)

    </option>

    <option
    value="nominal"
    <?= $voucher['tipe_diskon'] == 'nominal'
        ? 'selected'
        : ''; ?>>

        Nominal (Rp)

    </option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
    Nilai Diskon
</label>

<input
type="number"
name="nilai_diskon"
class="form-control"
value="<?= $voucher['nilai_diskon']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
    Minimal Belanja
</label>

<input
type="number"
name="minimal_belanja"
class="form-control"
value="<?= $voucher['minimal_belanja']; ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
    Tanggal Mulai
</label>

<input
type="date"
name="tanggal_mulai"
class="form-control"
value="<?= $voucher['tanggal_mulai']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
    Tanggal Selesai
</label>

<input
type="date"
name="tanggal_selesai"
class="form-control"
value="<?= $voucher['tanggal_selesai']; ?>"
required>

</div>

<div class="col-md-6 mb-3 d-flex align-items-center">

<div class="form-check form-switch mt-4">

<input
type="checkbox"
class="form-check-input"
name="aktif"
<?= $voucher['aktif'] == 1
    ? 'checked'
    : ''; ?>>

<label class="form-check-label">

    Voucher Aktif

</label>

</div>

</div>

</div>

</div>

<div class="d-flex justify-content-end gap-3">

<a
href="voucher.php"
class="btn-cancel">

    Batal

</a>

<button
type="submit"
name="simpan"
class="btn-save">

    <i class="bi bi-save"></i>

    Simpan Perubahan

</button>

</div>

</form>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['success'])): ?>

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

</body>
</html>