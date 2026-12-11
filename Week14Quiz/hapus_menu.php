
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_role(['Owner', 'Admin']);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($koneksi, "SELECT gambar FROM menus WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>alert('Data menu tidak ditemukan.'); window.location='menu.php';</script>";
    exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM menus WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    if (!empty($data['gambar'])) {
        $file_gambar = __DIR__ . '/uploads/' . basename($data['gambar']);

        if (is_file($file_gambar)) {
            unlink($file_gambar);
        }
    }

    echo "<script>alert('Menu berhasil dihapus!'); window.location='menu.php';</script>";
} else {
    mysqli_stmt_close($stmt);
    echo "<script>alert('Menu tidak dapat dihapus karena sudah digunakan dalam transaksi.'); window.location='menu.php';</script>";
}
exit;
?>
