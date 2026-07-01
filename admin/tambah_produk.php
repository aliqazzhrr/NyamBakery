<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';

cekRole('produk_tambah');

/** @var mysqli $conn */

/* Ambil kategori */
$kategori = mysqli_query($conn,"
    SELECT *
    FROM kategori_produk
    ORDER BY nama_kategori ASC
");

if(isset($_POST['simpan'])){

    $nama_produk = mysqli_real_escape_string(
        $conn,
        $_POST['nama_produk']
    );

    $kategori_id = (int)$_POST['kategori_id'];

    $sku = mysqli_real_escape_string(
        $conn,
        $_POST['sku']
    );

    $harga = (int)$_POST['harga'];

    $diskon = (int)$_POST['diskon'];

    $jumlah_stok = (int)$_POST['jumlah_stok'];

    $berat = (int)$_POST['berat'];

    $satuan_berat = mysqli_real_escape_string(
        $conn,
        $_POST['satuan_berat']
    );

    $jenis_kue = mysqli_real_escape_string(
        $conn,
        $_POST['jenis_kue'] ?? ''
    );

    $deskripsi = '';

    if(!empty($_POST['deskripsi'])){

        $deskripsi = implode(
            "\n\n====================\n\n",
            $_POST['deskripsi']
        );

        $deskripsi = mysqli_real_escape_string(
            $conn,
            $deskripsi
        );
    }

    $produk_baru = isset($_POST['produk_baru']) ? 1 : 0;

    $best_seller = isset($_POST['best_seller']) ? 1 : 0;

    $diarsipkan = isset($_POST['diarsipkan']) ? 1 : 0;

    $halal = isset($_POST['halal'])
        ? 'Ya'
        : 'Tidak';

    /* slug */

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

    /* supaya slug tidak duplicate */

    $cekSlug = mysqli_query(
        $conn,
        "SELECT id FROM produk WHERE slug='$slug'"
    );

    if(mysqli_num_rows($cekSlug) > 0){
        $slug .= '-' . time();
    }

    /* upload thumbnail */

    $thumbnail = '';

    if(!empty($_FILES['thumbnail']['name'])){

        $extensi = strtolower(
            pathinfo(
                $_FILES['thumbnail']['name'],
                PATHINFO_EXTENSION
            )
        );

        $allowed = ['jpg','jpeg','png','webp'];

        if(!in_array($extensi,$allowed)){
            die('Format gambar tidak didukung');
        }

        $thumbnail =
            uniqid('produk_') . '.' . $extensi;

        move_uploaded_file(
            $_FILES['thumbnail']['tmp_name'],
            "../uploads/produk/".$thumbnail
        );

    }
    /* insert produk */

    $insert = mysqli_query($conn,"
        INSERT INTO produk(
            kategori_id,
            nama_produk,
            slug,
            deskripsi,
            harga,
            berat,
            thumbnail,
            jenis_kue,
            sku,
            jumlah_stok,
            halal,
            best_seller,
            produk_baru,
            satuan_berat,
            diskon,
            diarsipkan
        ) VALUES(
            '$kategori_id',
            '$nama_produk',
            '$slug',
            '$deskripsi',
            '$harga',
            '$berat',
            '$thumbnail',
            '$jenis_kue',
            '$sku',
            '$jumlah_stok',
            '$halal',
            '$best_seller',
            '$produk_baru',
            '$satuan_berat',
            '$diskon',
            '$diarsipkan'
        )
    ");

    if($insert){

        $produk_id = mysqli_insert_id($conn);

        if(!empty($_FILES['galeri']['name'][0])){

            foreach($_FILES['galeri']['name'] as $key => $value){

                $extensi = strtolower(
                    pathinfo(
                        $value,
                        PATHINFO_EXTENSION
                    )
                );

                $allowed = ['jpg','jpeg','png','webp'];

                if(!in_array($extensi,$allowed)){
                    continue;
                }

                $nama_file =
                    uniqid('galeri_') . '.' . $extensi;

                move_uploaded_file(
                    $_FILES['galeri']['tmp_name'][$key],
                    "../uploads/galeri/".$nama_file
                );

                mysqli_query($conn,"
                    INSERT INTO galeri_produk(
                        produk_id,
                        gambar
                    ) VALUES(
                        '$produk_id',
                        '$nama_file'
                    )
                ");

            }
        }

        $_SESSION['success'] =
            'Produk berhasil ditambahkan';

        header("Location: produk.php");
        exit;

    }else{

        die(mysqli_error($conn));

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Tambah Produk</title>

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
            <i class="bi bi-plus-circle"></i>
            Tambah Produk
        </h2>

        <div class="d-flex gap-2">

            <a href="produk.php"
               class="btn-add-product">

                <i class="bi bi-arrow-left-circle"></i>
                Kembali

            </a>

        </div>

    </div>

    <form method="POST"
          enctype="multipart/form-data">

        <!-- INFORMASI PRODUK -->

        <div class="card card-custom mb-4">

            <div class="card-body">

                <h5 class="mb-4">
                    Informasi Produk
                </h5>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Nama Produk</label>

                        <input type="text"
                               name="nama_produk"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Kategori</label>

                        <select name="kategori_id"
                                class="form-select"
                                required>

                            <option value="">
                                Pilih Kategori
                            </option>

                            <?php while($k = mysqli_fetch_assoc($kategori)): ?>

                                <option value="<?= $k['id']; ?>">
                                    <?= $k['nama_kategori']; ?>
                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>SKU</label>

                        <input type="text"
                               name="sku"
                               class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Harga</label>

                        <input type="number"
                               name="harga"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Diskon (%)</label>

                        <input type="number"
                               name="diskon"
                               value="0"
                               class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Stok</label>

                        <input type="number"
                               name="jumlah_stok"
                               class="form-control"
                               value="0">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Berat</label>

                        <input type="number"
                               name="berat"
                               class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Satuan Berat</label>

                        <select name="satuan_berat"
                                class="form-select">

                            <option value="gram">
                                Gram
                            </option>

                            <option value="kg">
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

                <h5 class="mb-4">
                    Detail Produk
                </h5>

                <div id="deskripsiContainer">

                    <div class="deskripsi-item mb-3">

                        <textarea
                            name="deskripsi[]"
                            class="form-control"
                            rows="5"
                            placeholder="Masukkan detail produk"></textarea>

                    </div>

                </div>

                <button type="button"
                        class="btn-add-detail"
                        onclick="tambahDeskripsi()">

                    <i class="bi bi-plus-circle"></i>
                    Tambah Detail

                </button>

            </div>

        </div>

        <!-- STATUS PRODUK -->

        <div class="card card-custom mb-4">

            <div class="card-body">

                <h5 class="mb-4">
                    Status Produk
                </h5>

                <div class="form-check form-switch">

                    <input class="form-check-input"
                           type="checkbox"
                           name="produk_baru">

                    <label class="form-check-label">
                        Produk Baru 🆕
                    </label>

                </div>

                <div class="form-check form-switch">

                    <input class="form-check-input"
                           type="checkbox"
                           name="best_seller">

                    <label class="form-check-label">
                        Best Seller 🔥
                    </label>

                </div>

                <div class="form-check form-switch">

                    <input class="form-check-input"
                           type="checkbox"
                           name="halal">

                    <label class="form-check-label">
                        Halal ✅
                    </label>

                </div>

                <div class="form-check form-switch">

                    <input class="form-check-input"
                           type="checkbox"
                           name="diarsipkan">

                    <label class="form-check-label">
                        Arsipkan Produk 📦
                    </label>

                </div>

                <hr>

                <!-- THUMBNAIL -->

                <label>
                    Thumbnail Utama
                </label>

                <input type="file"
                       name="thumbnail"
                       class="form-control mb-3"
                       onchange="previewImage(event)">

                <img id="preview"
                     style="max-width:200px;
                            border-radius:15px;
                            display:none;">

                <!-- GALERI -->

                <label>
                    Galeri Produk
                </label>

                <input type="file"
                       name="galeri[]"
                       multiple
                       class="form-control">

            </div>

        </div>

        <!-- BUTTON -->

        <div class="d-flex justify-content-end gap-3 mt-4">

            <a href="produk.php"
               class="btn-batal">

                <i class="bi bi-x-circle"></i>
                Batal

            </a>

            <button type="submit"
                    name="simpan"
                    class="btn-simpan">

                <i class="bi bi-check-circle-fill"></i>
                Simpan Produk

            </button>

        </div>

    </form>

</div>
</div>

<script>

function previewImage(event){

    let preview =
        document.getElementById('preview');

    preview.src =
        URL.createObjectURL(event.target.files[0]);

    preview.style.display = 'block';
}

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

        <button type="button"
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

</body>
</html>