<?php
session_start();

$notifSuccess = '';

if (isset($_SESSION['success'])) {
    $notifSuccess = $_SESSION['success'];
    unset($_SESSION['success']);
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';

cekRole('produk_edit');

/** @var mysqli $conn */

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/*
|--------------------------------------------------------------------------
| DATA PRODUK
|--------------------------------------------------------------------------
*/

$queryProduk = mysqli_query($conn, "
    SELECT *
    FROM produk
    WHERE id = '$id'
");

$produk = mysqli_fetch_assoc($queryProduk);

if (!$produk) {
    die("Produk tidak ditemukan");
}

/*
|--------------------------------------------------------------------------
| DATA KATEGORI
|--------------------------------------------------------------------------
*/

$kategori = mysqli_query($conn, "
    SELECT *
    FROM kategori_produk
    ORDER BY nama_kategori ASC
");

/*
|--------------------------------------------------------------------------
| GALERI PRODUK
|--------------------------------------------------------------------------
*/

$queryGaleri = mysqli_query($conn, "
    SELECT *
    FROM galeri_produk
    WHERE produk_id = '$id'
    ORDER BY id DESC
");

/*
|--------------------------------------------------------------------------
| UPDATE PRODUK
|--------------------------------------------------------------------------
*/

if (isset($_POST['update'])) {

    $nama_produk   = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori_id   = (int) $_POST['kategori_id'];
    $sku           = mysqli_real_escape_string($conn, $_POST['sku']);
    $harga         = $_POST['harga'];
    $diskon        = $_POST['diskon'];
    $jumlah_stok   = $_POST['jumlah_stok'];
    $berat         = $_POST['berat'];
    $satuan_berat  = $_POST['satuan_berat'];

    /*
    |--------------------------------------------------------------------------
    | DESKRIPSI
    |--------------------------------------------------------------------------
    */

    $deskripsi = '';

    if (!empty($_POST['deskripsi'])) {

        $deskripsi = implode(
            "\n\n====================\n\n",
            $_POST['deskripsi']
        );

        $deskripsi = mysqli_real_escape_string(
            $conn,
            $deskripsi
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS PRODUK
    |--------------------------------------------------------------------------
    */

    $produk_baru = isset($_POST['produk_baru']) ? 1 : 0;
    $best_seller = isset($_POST['best_seller']) ? 1 : 0;
    $diarsipkan  = isset($_POST['diarsipkan']) ? 1 : 0;

    $halal = isset($_POST['halal'])
        ? 'Ya'
        : 'Tidak';

    /*
    |--------------------------------------------------------------------------
    | SLUG
    |--------------------------------------------------------------------------
    */

    $slug = strtolower(
        trim(
            preg_replace(
                '/[^A-Za-z0-9]+/',
                '-',
                $nama_produk
            ),
            '-'
        )
    );

    /*
    |--------------------------------------------------------------------------
    | UPLOAD THUMBNAIL
    |--------------------------------------------------------------------------
    */

    $thumbnail = $produk['thumbnail'];

    if (!empty($_FILES['thumbnail']['name'])) {

        if (
            !empty($produk['thumbnail']) &&
            file_exists("../uploads/produk/" . $produk['thumbnail'])
        ) {
            unlink("../uploads/produk/" . $produk['thumbnail']);
        }

        $extensi = strtolower(
            pathinfo(
                $_FILES['thumbnail']['name'],
                PATHINFO_EXTENSION
            )
        );

        $thumbnail = uniqid('produk_') . '.' . $extensi;

        move_uploaded_file(
            $_FILES['thumbnail']['tmp_name'],
            "../uploads/produk/" . $thumbnail
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATABASE
    |--------------------------------------------------------------------------
    */

    $update = mysqli_query($conn, "
        UPDATE produk SET

            kategori_id    = '$kategori_id',
            nama_produk    = '$nama_produk',
            slug           = '$slug',
            deskripsi      = '$deskripsi',
            harga          = '$harga',
            berat          = '$berat',
            thumbnail      = '$thumbnail',
            sku            = '$sku',
            jumlah_stok    = '$jumlah_stok',
            halal          = '$halal',
            best_seller    = '$best_seller',
            produk_baru    = '$produk_baru',
            satuan_berat   = '$satuan_berat',
            diskon         = '$diskon',
            diarsipkan     = '$diarsipkan'

        WHERE id = '$id'
    ");

    /*
    |--------------------------------------------------------------------------
    | UPLOAD GALERI
    |--------------------------------------------------------------------------
    */

    if (!empty($_FILES['galeri']['name'][0])) {

        foreach ($_FILES['galeri']['name'] as $key => $value) {

            $extensi = strtolower(
                pathinfo(
                    $value,
                    PATHINFO_EXTENSION
                )
            );

            $nama_file = uniqid('galeri_') . '.' . $extensi;

            move_uploaded_file(
                $_FILES['galeri']['tmp_name'][$key],
                "../uploads/galeri/" . $nama_file
            );

            mysqli_query($conn, "
                INSERT INTO galeri_produk (
                    produk_id,
                    gambar
                ) VALUES (
                    '$id',
                    '$nama_file'
                )
            ");
        }
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    if ($update) {

        $_SESSION['success'] =
            'Produk berhasil diperbarui';

        header("Location: produk.php");
        exit;

    } else {

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

        <script>
        Swal.fire({
            icon:'error',
            title:'Gagal!',
            text:'Produk gagal diperbarui',
            confirmButtonColor:'#dc3545'
        });
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">
    <?php include 'sidebar.php'; ?>
</div>

<div class="main-content">

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="bi bi-pencil-square"></i>
            Edit Produk
        </h2>

        <a href="produk.php" class="btn-add-product">
            <i class="bi bi-arrow-left-circle"></i>
            Kembali
        </a>

    </div>

    <form method="POST" enctype="multipart/form-data">

    <!-- INFORMASI PRODUK -->

    <div class="card card-custom mb-4">
        <div class="card-body">

            <h5 class="card-title-custom">
                Informasi Produk
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Nama Produk</label>
                    <input
                        type="text"
                        name="nama_produk"
                        class="form-control"
                        value="<?= $produk['nama_produk']; ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>SKU</label>
                    <input
                        type="text"
                        name="sku"
                        class="form-control"
                        value="<?= $produk['sku']; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Kategori</label>

                    <select
                        name="kategori_id"
                        class="form-select"
                        required>

                        <option value="">
                            Pilih Kategori
                        </option>

                        <?php
                        mysqli_data_seek($kategori,0);
                        while($k = mysqli_fetch_assoc($kategori)):
                        ?>

                        <option
                            value="<?= $k['id']; ?>"
                            <?= ($produk['kategori_id'] == $k['id']) ? 'selected' : ''; ?>>

                            <?= $k['nama_kategori']; ?>

                        </option>

                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Harga</label>

                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        value="<?= $produk['harga']; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Diskon (%)</label>

                    <input
                        type="number"
                        name="diskon"
                        class="form-control"
                        value="<?= $produk['diskon']; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Stok</label>

                    <input
                        type="number"
                        name="jumlah_stok"
                        class="form-control"
                        value="<?= $produk['jumlah_stok']; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Berat</label>

                    <input
                        type="number"
                        name="berat"
                        class="form-control"
                        value="<?= $produk['berat']; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Satuan Berat</label>

                    <select
                        name="satuan_berat"
                        class="form-select">

                        <option
                            value="gram"
                            <?= ($produk['satuan_berat']=='gram') ? 'selected' : ''; ?>>
                            Gram
                        </option>

                        <option
                            value="kg"
                            <?= ($produk['satuan_berat']=='kg') ? 'selected' : ''; ?>>
                            Kg
                        </option>

                    </select>

                </div>

            </div>

        </div>
    </div>

    <!-- DETAIL PRODUK -->

    <div class="card card-custom mb-4">
        <div class="card-body">

            <h5 class="card-title-custom">
                Detail Produk
            </h5>

            <?php
            $detailProduk = explode(
                "====================",
                $produk['deskripsi']
            );
            ?>

            <div id="deskripsiContainer">

                <?php foreach($detailProduk as $detail): ?>

                <div class="deskripsi-item mb-3">

                    <textarea
                        name="deskripsi[]"
                        class="form-control mb-2"
                        rows="5"><?= trim($detail); ?></textarea>

                </div>

                <?php endforeach; ?>

            </div>

            <button
                type="button"
                class="btn-add-detail"
                onclick="tambahDeskripsi()">

                <i class="bi bi-plus-circle"></i>
                Tambah Detail

            </button>

        </div>
    </div>

    <!-- STATUS -->

    <div class="card card-custom mb-4">
        <div class="card-body">

            <h5 class="card-title-custom">
                Status Produk
            </h5>

            <div class="form-check form-switch">
                <input class="form-check-input"
                       type="checkbox"
                       name="produk_baru"
                       <?= ($produk['produk_baru']==1) ? 'checked' : ''; ?>>

                <label class="form-check-label">
                    Produk Baru 🆕
                </label>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input"
                       type="checkbox"
                       name="best_seller"
                       <?= ($produk['best_seller']==1) ? 'checked' : ''; ?>>

                <label class="form-check-label">
                    Best Seller 🔥
                </label>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input"
                       type="checkbox"
                       name="halal"
                       <?= ($produk['halal']=='Ya') ? 'checked' : ''; ?>>

                <label class="form-check-label">
                    Halal ✅
                </label>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input"
                       type="checkbox"
                       name="diarsipkan"
                       <?= ($produk['diarsipkan']==1) ? 'checked' : ''; ?>>

                <label class="form-check-label">
                    Arsipkan Produk 📦
                </label>
            </div>

            <hr>

            <?php
            $gambar = "../uploads/produk/".$produk['thumbnail'];
            ?>

            <h6 class="mt-4 mb-3">
                Thumbnail Saat Ini
            </h6>

            <div class="position-relative d-inline-block mb-4">

                <img
                    src="<?= $gambar; ?>"
                    class="thumbnail-preview">

                <?php if(!empty($produk['thumbnail'])): ?>

                <a href="hapus_thumbnail.php?id=<?= $produk['id']; ?>"
                   class="btn-delete-image position-absolute top-0 end-0"
                   onclick="return confirm('Yakin ingin menghapus thumbnail ini?')">

                    <i class="bi bi-trash"></i>

                </a>

                <?php endif; ?>

            </div>

            <h6 class="mb-3">
                Galeri Produk
            </h6>

            <div class="d-flex flex-wrap gap-3 mb-4">

                <?php while($g = mysqli_fetch_assoc($queryGaleri)): ?>

                    <div class="gallery-item">

                        <div class="position-relative">

                            <img
                                src="../uploads/galeri/<?= $g['gambar']; ?>"
                                class="gallery-preview">

                            <a href="hapus_galeri.php?id=<?= $g['id']; ?>&produk=<?= $id; ?>"
                            class="btn-delete-image position-absolute top-0 end-0"
                            onclick="return confirm('Yakin ingin menghapus foto ini?')">

                                <i class="bi bi-trash"></i>

                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

            <hr>

            <label class="form-label">
                Thumbnail Baru
            </label>

            <input
                type="file"
                name="thumbnail"
                class="form-control mb-3">

            <label class="form-label">
                Tambah Foto Galeri
            </label>

            <input
                type="file"
                name="galeri[]"
                multiple
                class="form-control">

        </div>
    </div>

    <!-- TOMBOL -->

    <div class="d-flex justify-content-end align-items-center gap-3 mt-5 pt-3">

        <a href="produk.php" class="btn-batal">
            <i class="bi bi-x-circle"></i>
            Batal
        </a>

        <button
            type="submit"
            name="update"
            class="btn-simpan">

            <i class="bi bi-floppy-fill"></i>
            Simpan Perubahan

        </button>

    </div>

    </form>

</div>
</div>

<script>

function tambahDeskripsi(){

    let container =
    document.getElementById('deskripsiContainer');

    let item =
    document.createElement('div');

    item.className =
    'deskripsi-item mb-3';

    item.innerHTML = `
        <textarea
            name="deskripsi[]"
            class="form-control mb-2"
            rows="5"
            placeholder="Masukkan detail produk">
        </textarea>

        <button
            type="button"
            class="btn-delete-detail"
            onclick="hapusDeskripsi(this)">
            <i class="bi bi-trash"></i>
            Hapus Detail
        </button>
    `;

    container.appendChild(item);
}

function hapusDeskripsi(btn){
    btn.parentElement.remove();
}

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