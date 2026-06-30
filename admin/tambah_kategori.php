```php
<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

if(isset($_POST['simpan'])){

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
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Kategori sudah ada!');
        </script>
        ";

    }else{

        $insert = mysqli_query($conn,"
            INSERT INTO kategori_produk(
                nama_kategori,
                slug,
                icon_url
            ) VALUES(
                '$nama_kategori',
                '$slug',
                '$icon_url'
            )
        ");

        if($insert){

            $_SESSION['success'] =
            'Kategori berhasil ditambahkan';

            header("Location: kategori.php");
            exit;

        }else{

            echo "
            <script>
                alert('Gagal menambahkan kategori');
            </script>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Kategori - NyamBakery</title>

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

    <h2 class="page-title">
        🏷️ Tambah Kategori
    </h2>

    <a
    href="kategori.php"
    class="btn-back">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</div>

<form method="POST">

<div class="card card-custom">

<div class="card-body">

<h5 class="mb-4">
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
placeholder="Contoh: Cookies"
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
placeholder="🍪">

<small class="text-muted">
Contoh icon:
🍪 Cookies
🎂 Cake
🥐 Pastry
🍞 Bread
🍩 Donat
🍫 Brownies
</small>
</div>

<div class="d-flex justify-content-end gap-3 mt-4">
    <a
    href="kategori.php"
    class="btn-cancel">
        <i class="bi bi-x-circle"></i>
        Batal
    </a>

    <button
    type="submit"
    name="simpan"
    class="btn-save">

        <i class="bi bi-floppy"></i>
        Simpan Kategori

    </button>
</div>
</div>
</div>
</form>
</div>
</div>
</body>
</html>
