<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_kedai"
);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>