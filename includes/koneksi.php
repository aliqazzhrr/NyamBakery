<?php

$host = "localhost";
$user = "aliqa";
$pass = "";
$db   = "nyambakery";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}