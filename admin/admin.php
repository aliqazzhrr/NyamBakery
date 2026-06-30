<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';
require_once '../includes/permission.php';

/** @var mysqli $conn */

cekRole('admin');

$akses = getAkses();

/*
|--------------------------------------------------------------------------
| FILTER
|--------------------------------------------------------------------------
*/

$where = "WHERE 1=1";

if(!empty($_GET['keyword'])){

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $where .= "
        AND (
            nama_lengkap LIKE '%$keyword%'
            OR username LIKE '%$keyword%'
        )
    ";
}

if(!empty($_GET['role'])){

    $role = mysqli_real_escape_string(
        $conn,
        $_GET['role']
    );

    $where .= "
        AND role='$role'
    ";
}

/*
|--------------------------------------------------------------------------
| DATA ADMIN
|--------------------------------------------------------------------------
*/

$queryAdmin = mysqli_query($conn,"
    SELECT *
    FROM admin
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

<title>Kelola Admin - NyamBakery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

    <!-- HEADER -->

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <h2 class="page-title mb-0">
            👨‍💼 Kelola Admin
        </h2>

        <?php if($akses['admin_tambah'] == 1): ?>
        <a href="tambah_admin.php"
           class="btn-add-product">

            <i class="bi bi-plus-circle-fill"></i>
            Tambah Admin

        </a>
        <?php endif; ?>

    </div>

    <!-- SEARCH -->

    <form method="GET" id="filterForm">

        <div class="card-custom p-4 mb-4">

            <div class="search-filter-wrapper d-flex gap-3">

                <div class="search-box flex-grow-1">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        name="keyword"
                        id="keyword"
                        class="form-control"
                        placeholder="Cari admin..."
                        autocomplete="off"
                        value="<?= $_GET['keyword'] ?? ''; ?>">

                </div>

                <div class="kategori-box">

                    <i class="bi bi-funnel"></i>

                    <select
                        name="role"
                        id="role">

                        <option value="">
                            Semua Role
                        </option>

                        <option value="super_admin"
                        <?= (($_GET['role'] ?? '') == 'super_admin') ? 'selected' : ''; ?>>
                            Super Admin
                        </option>

                        <option value="editor"
                        <?= (($_GET['role'] ?? '') == 'editor') ? 'selected' : ''; ?>>
                            Editor
                        </option>

                        <option value="viewer"
                        <?= (($_GET['role'] ?? '') == 'viewer') ? 'selected' : ''; ?>>
                            Viewer
                        </option>

                    </select>

                </div>

            </div>

        </div>

    </form>

    <!-- TABEL -->

    <div class="card-custom p-4">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>No. WA</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($queryAdmin) > 0): ?>

                    <?php while($admin = mysqli_fetch_assoc($queryAdmin)): ?>

                    <tr>

                        <td>
                            <strong>
                                <?= $admin['nama_lengkap']; ?>
                            </strong>
                        </td>

                        <td>
                            <?= $admin['username']; ?>
                        </td>

                        <td>
                            <?= $admin['password']; ?>
                        </td>

                        <td><?= $admin['no_wa']; ?></td>

                        <td>

                            <?php if($admin['role'] == 'super_admin'): ?>
                                <span class="badge bg-danger">
                                    Super Admin
                                </span>

                            <?php elseif($admin['role'] == 'editor'): ?>
                                <span class="badge bg-warning text-dark">
                                    Editor
                                </span>

                            <?php else: ?>
                                <span class="badge bg-secondary">
                                    Viewer
                                </span>
                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if($admin['status'] == 'Aktif'): ?>
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>
                            <?php endif; ?>

                        </td>

                        <td width="170">

                            <div class="action-group">

                                <?php if($akses['admin_view'] == 1): ?>
                                <a href="view_admin.php?id=<?= $admin['id']; ?>"
                                class="action-btn btn-view"
                                title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php endif; ?>

                                <?php if($akses['admin_edit'] == 1): ?>
                                <a href="edit_admin.php?id=<?= $admin['id']; ?>"
                                class="action-btn btn-edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php endif; ?>

                                <?php if($akses['admin_hapus'] == 1): ?>
                                <a href="hapus_admin.php?id=<?= $admin['id']; ?>"
                                class="action-btn btn-delete btn-hapus"
                                data-nama="<?= $admin['nama_lengkap']; ?>"
                                title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="6"
                            class="text-center py-5">

                            <i class="bi bi-person-x fs-1 text-secondary"></i>

                            <br><br>

                            Data admin tidak ditemukan.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

const form = document.getElementById('filterForm');
const keyword = document.getElementById('keyword');
const role = document.getElementById('role');

let timer;

keyword.addEventListener('keyup', function(){

    clearTimeout(timer);

    timer = setTimeout(function(){

        form.submit();

    },500);

});

role.addEventListener('change', function(){

    form.submit();

});

document.querySelectorAll('.btn-hapus').forEach(button => {

    button.addEventListener('click', function(e){

        e.preventDefault();

        const url = this.href;
        const nama = this.dataset.nama;

        Swal.fire({
            title: 'Hapus Admin?',
            html: '<b>' + nama + '</b>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#1B475D',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if(result.isConfirmed){

                window.location.href = url;

            }

        });

    });

});

</script>

</body>
</html>