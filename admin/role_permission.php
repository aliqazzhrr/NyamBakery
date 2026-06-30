<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

$keyword = '';

$where = '';

if(isset($_GET['keyword']) && $_GET['keyword'] != ''){

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $where = "
        WHERE role_name
        LIKE '%$keyword%'
    ";
}

$query = mysqli_query($conn,"
    SELECT *
    FROM role_permission
    $where
    ORDER BY id ASC
");
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Role Permission</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/style.css">

<style>

.permission-toggle{
    width:70px !important;
    height:38px !important;
    cursor:pointer;
    border-radius:50px !important;
}

.permission-toggle:checked{
    background-color:#16a34a !important;
    border-color:#16a34a !important;
}

.permission-toggle:focus{
    box-shadow:none !important;
}

</style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title">
        <i class="bi bi-shield-lock"></i>
        Manajemen Peran
    </h2>

</div>

<form method="GET">



</form>

<div class="card-custom p-4">

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

    <th>Role</th>
    <th>Dashboard</th>
    <th>Produk</th>
    <th>Kategori</th>
    <th>Promo</th>
    <th>Banner</th>
    <th>Pesanan</th>
    <th>Admin</th>

</tr>

</thead>
<tbody>

<?php while($r = mysqli_fetch_assoc($query)): ?>

<tr>

    <td>

        <strong>
            <?= ucfirst($r['role_name']); ?>
        </strong>

    </td>

    <td>
        <div class="form-check form-switch">
            <input
            type="checkbox"
            class="form-check-input permission-toggle"
            data-id="<?= $r['id']; ?>"
            data-field="dashboard"
            <?= $r['dashboard'] ? 'checked' : ''; ?>>
        </div>
    </td>

    <td>
        <div class="form-check form-switch">
            <input
            type="checkbox"
            class="form-check-input permission-toggle"
            data-id="<?= $r['id']; ?>"
            data-field="produk"
            <?= $r['produk'] ? 'checked' : ''; ?>>
        </div>
    </td>

    <td>
        <div class="form-check form-switch">
            <input
            type="checkbox"
            class="form-check-input permission-toggle"
            data-id="<?= $r['id']; ?>"
            data-field="kategori"
            <?= $r['kategori'] ? 'checked' : ''; ?>>
        </div>
    </td>

    <td>
        <div class="form-check form-switch">
            <input
            type="checkbox"
            class="form-check-input permission-toggle"
            data-id="<?= $r['id']; ?>"
            data-field="promo"
            <?= $r['promo'] ? 'checked' : ''; ?>>
        </div>
    </td>

    <td>
        <div class="form-check form-switch">
            <input
            type="checkbox"
            class="form-check-input permission-toggle"
            data-id="<?= $r['id']; ?>"
            data-field="banner"
            <?= $r['banner'] ? 'checked' : ''; ?>>
        </div>
    </td>

    <td>
        <div class="form-check form-switch">
            <input
            type="checkbox"
            class="form-check-input permission-toggle"
            data-id="<?= $r['id']; ?>"
            data-field="pesanan"
            <?= $r['pesanan'] ? 'checked' : ''; ?>>
        </div>
    </td>

    <td>
        <div class="form-check form-switch">
            <input
            type="checkbox"
            class="form-check-input permission-toggle"
            data-id="<?= $r['id']; ?>"
            data-field="admin"
            <?= $r['admin'] ? 'checked' : ''; ?>>
        </div>
    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.permission-toggle')
.forEach(function(toggle){

    toggle.addEventListener('change', function(){

        let id = this.dataset.id;

        let field = this.dataset.field;

        let value = this.checked ? 1 : 0;

        fetch('update_permission.php',{

            method:'POST',

            headers:{
                'Content-Type':
                'application/x-www-form-urlencoded'
            },

            body:
                'id=' + id +
                '&field=' + field +
                '&value=' + value

        })

        .then(response => response.text())

        .then(data => {

            if(data == 'success'){

                Swal.fire({

                    toast:true,
                    position:'top-end',
                    icon:'success',
                    title:'Permission diperbarui',
                    showConfirmButton:false,
                    timer:1500

                });

            }else{

                Swal.fire({

                    toast:true,
                    position:'top-end',
                    icon:'error',
                    title:'Gagal memperbarui permission',
                    showConfirmButton:false,
                    timer:1500

                });

            }

        });

    });

});

</script>

</body>
</html>