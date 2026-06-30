<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

$id = (int)($_GET['id'] ?? 0);

$query = mysqli_query($conn,"
SELECT *
FROM kategori_produk
WHERE id='$id'
");

$kategori = mysqli_fetch_assoc($query);

if(!$kategori){
    die("Kategori tidak ditemukan");
}

if(isset($_POST['update'])){

    $nama_kategori = mysqli_real_escape_string(
        $conn,
        trim($_POST['nama_kategori'])
    );

    $icon_url = mysqli_real_escape_string(
        $conn,
        trim($_POST['icon_url'])
    );

    $slug = strtolower(
        trim(
            preg_replace(
                '/[^A-Za-z0-9]+/',
                '-',
                $nama_kategori
            ),
            '-'
        )
    );

    $cek = mysqli_query($conn,"
    SELECT *
    FROM kategori_produk
    WHERE nama_kategori='$nama_kategori'
    AND id != '$id'
    ");

    if(mysqli_num_rows($cek) > 0){

        $_SESSION['error'] =
        'Kategori sudah digunakan';

    }else{

        mysqli_query($conn,"
        UPDATE kategori_produk
        SET
            nama_kategori='$nama_kategori',
            slug='$slug',
            icon_url='$icon_url'
        WHERE id='$id'
        ");

        $_SESSION['success'] =
        'Kategori berhasil diperbarui';

        header("Location: kategori.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="container-fluid">

<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>

        <h2 class="page-title mb-1">
            ✏️ Edit Kategori
        </h2>

        <p class="text-muted mb-0">
            Ubah informasi kategori produk
        </p>

    </div>

    <a href="kategori.php" class="btn-back">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</div>

<!-- FORM -->

<form method="POST">

<div class="card-custom p-4">

    <h5 class="fw-bold mb-4">

        Informasi Kategori

    </h5>

    <div class="mb-3">

        <label class="form-label">

            Nama Kategori

        </label>

        <input
        type="text"
        name="nama_kategori"
        class="form-control"
        value="<?= htmlspecialchars($kategori['nama_kategori']); ?>"
        required>

    </div>

    <div class="mb-3">

        <label class="form-label">

            Icon Emoji

        </label>

        <input
        type="text"
        name="icon_url"
        class="form-control"
        value="<?= htmlspecialchars($kategori['icon_url'] ?? ''); ?>"
        placeholder="🍪">

        <small class="text-muted">

            Contoh:
            🍪 Cookies
            🎂 Cake
            🥐 Pastry
            🍞 Bread
            🍩 Donat
            🍫 Brownies

        </small>

    </div>

    <div class="mb-3">

        <label class="form-label">

            Slug Otomatis

        </label>

        <input
        type="text"
        class="form-control"
        value="<?= htmlspecialchars($kategori['slug'] ?? ''); ?>"
        readonly>

        <small class="text-muted">

            Slug akan diperbarui otomatis berdasarkan nama kategori.

        </small>

    </div>

    <div class="d-flex justify-content-end gap-3 mt-4">

        <a href="kategori.php" class="btn-cancel">

            <i class="bi bi-x-circle"></i>
            Batal

        </a>

        <button
        type="submit"
        name="update"
        class="btn-save">

            <i class="bi bi-floppy"></i>
            Simpan Perubahan

        </button>

    </div>

</div>

</form>

</div>

</div>

</body>
</html>