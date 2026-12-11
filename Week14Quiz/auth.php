
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memastikan pengguna sudah login dan memilih PIC jika berperan sebagai Kasir.
function wajib_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    $halaman = basename($_SERVER['PHP_SELF']);

    if (
        ($_SESSION['role'] ?? '') === 'Kasir' &&
        empty($_SESSION['kasir_id']) &&
        $halaman !== 'pilih_kasir.php'
    ) {
        header("Location: pilih_kasir.php");
        exit;
    }
}

// Membatasi akses halaman berdasarkan role pengguna.
function wajib_role($daftar_role)
{
    wajib_login();

    if (!in_array($_SESSION['role'], $daftar_role, true)) {
        http_response_code(403);

        echo "
        <!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <title>Akses Ditolak</title>
        </head>
        <body>
            <h2>Akses Ditolak!</h2>
            <p>Maaf, akun Anda tidak memiliki hak akses ke halaman ini.</p>
            <a href='index.php'>Kembali ke Dashboard</a>
        </body>
        </html>
        ";

        exit;
    }
}

// Memeriksa apakah role termasuk dalam daftar yang diizinkan.
function cek_role($daftar_role)
{
    return isset($_SESSION['role']) &&
           in_array($_SESSION['role'], $daftar_role, true);
}

// Mengambil nama pengguna yang sedang login.
function nama_pengguna()
{
    return htmlspecialchars(
        $_SESSION['nama'] ?? 'Pengguna',
        ENT_QUOTES,
        'UTF-8'
    );
}

// Mengambil role pengguna yang sedang login.
function role_pengguna()
{
    return htmlspecialchars(
        $_SESSION['role'] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

// Mengambil nama PIC kasir yang sedang bertugas.
function nama_pic_kasir()
{
    return htmlspecialchars(
        $_SESSION['nama_kasir'] ?? 'Kasir',
        ENT_QUOTES,
        'UTF-8'
    );
}

// Mengambil ID PIC kasir yang sedang bertugas.
function id_pic_kasir()
{
    return (int)($_SESSION['kasir_id'] ?? 0);
}

?>
