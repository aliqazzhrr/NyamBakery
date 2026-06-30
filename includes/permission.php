<?php

function getAkses(){

    global $conn;

    if(!isset($_SESSION['role'])){
        return false;
    }

    $role = $_SESSION['role'];

    $query = mysqli_query($conn,"
        SELECT *
        FROM role_permission
        WHERE role_name='$role'
        LIMIT 1
    ");

    return mysqli_fetch_assoc($query);
}

function cekRole($menu){

    $akses = getAkses();

    if(!$akses){
        header("Location: dashboard.php");
        exit;
    }

    if(!isset($akses[$menu]) || $akses[$menu] != 1){
        header("Location: dashboard.php");
        exit;
    }
}