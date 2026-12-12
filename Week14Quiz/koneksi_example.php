
<?php
$host = "localhost";
$username = "USERNAME_DATABASE";
$password = "PASSWORD_DATABASE";
$database = "NAMA_DATABASE";

$koneksi = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>
