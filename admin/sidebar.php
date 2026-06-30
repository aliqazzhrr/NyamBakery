<?php

$currentPage = basename($_SERVER['PHP_SELF']);



if(!isset($_SESSION)){
    session_start();
}

if(!isset($conn)){
    require_once '../includes/koneksi.php';
    /** @var mysqli $conn */
}

$role = $_SESSION['role'];


$queryRole = mysqli_query($conn,"
    SELECT *
    FROM role_permission
    WHERE role_name='$role'
    LIMIT 1
");

$akses = mysqli_fetch_assoc($queryRole);

$currentPage = basename($_SERVER['PHP_SELF']);

?>
<div class="sidebar">

    <div class="sidebar-header">

        <h3>
            🍞 NyamBakery
        </h3>

        <small>
            Management System
        </small>

    </div>

    <ul class="sidebar-menu">

        <li>
            <a
            href="dashboard.php"
            class="<?= ($currentPage == 'dashboard.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a
            href="produk.php"
            class="<?= in_array($currentPage,[
                'produk.php',
                'tambah_produk.php',
                'edit_produk.php',
                'view_produk.php'
            ]) ? 'active-menu' : ''; ?>">
                <i class="bi bi-box-seam"></i>
                Produk
            </a>
        </li>

        <li>
            <a
            href="kategori.php"
            class="<?= ($currentPage == 'kategori.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-tags"></i>
                Kategori
            </a>
        </li>

        <li>
            <a
            href="banner.php"
            class="<?= ($currentPage == 'banner.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-image"></i>
                Banner
            </a>
        </li>

        <?php if($akses['promo'] == 1): ?>
        <li>
            <a
            href="promo.php"
            class="<?= in_array($currentPage,[
                'promo.php',
                'tambah_promo.php',
                'edit_promo.php'
            ]) ? 'active-menu' : ''; ?>">
                <i class="bi bi-percent"></i>
                Promo
            </a>
        </li>
        <?php endif; ?>

        <li>
            <a
            href="pesanan.php"
            class="<?= ($currentPage == 'pesanan.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-cart-check"></i>
                Pesanan
            </a>
        </li>

        <li>
            <a
            href="admin.php"
            class="<?= ($currentPage == 'admin.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-people"></i>
                Admin
            </a>
        </li>

        <li>
            <a
            href="role_permission.php"
            class="<?= ($currentPage == 'role_permission.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-shield-lock"></i>
                Manajemen Peran
            </a>
        </li>

        <li class="mt-4">
            <a href="logout.php" class="logout-link">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>
        </li>

    </ul>

</div>