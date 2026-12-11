
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['simpan_transaksi'])) {
    header("Location: transaksi.php");
    exit;
}

// Ambil identitas PIC kasir jika login sebagai Kasir.
$kasir_id = null;

if ($_SESSION['role'] === 'Kasir') {
    if (empty($_SESSION['kasir_id'])) {
        header("Location: pilih_kasir.php");
        exit;
    }

    $kasir_id = (int) $_SESSION['kasir_id'];
}

$nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
$menu_id_arr = $_POST['menu_id'] ?? [];
$jumlah_arr = $_POST['jumlah'] ?? [];

if (
    $nama_pelanggan === '' ||
    !is_array($menu_id_arr) ||
    !is_array($jumlah_arr) ||
    count($menu_id_arr) === 0 ||
    count($menu_id_arr) !== count($jumlah_arr)
) {
    echo "<script>
        alert('Data transaksi belum lengkap.');
        window.location='transaksi.php';
    </script>";
    exit;
}

mysqli_begin_transaction($koneksi);

try {

    // Validasi identitas kasir yang dipilih.
    if ($kasir_id !== null) {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id
             FROM daftar_kasir
             WHERE id = ? AND status = 'Aktif'
             LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "i", $kasir_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $cek_kasir = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$cek_kasir) {
            throw new Exception("Identitas kasir tidak valid. Silakan pilih ulang.");
        }
    }

    // Gabungkan menu yang sama jika dipilih lebih dari satu baris.
    $pesanan = [];

    foreach ($menu_id_arr as $index => $menu_id) {
        $menu_id = filter_var($menu_id, FILTER_VALIDATE_INT);
        $jumlah = filter_var(
            $jumlah_arr[$index] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$menu_id || !$jumlah || $jumlah < 1) {
            throw new Exception("Pilihan menu atau jumlah tidak valid.");
        }

        if (!isset($pesanan[$menu_id])) {
            $pesanan[$menu_id] = 0;
        }

        $pesanan[$menu_id] += $jumlah;
    }

    if (count($pesanan) === 0) {
        throw new Exception("Pilih minimal satu menu.");
    }

    // Periksa harga dan stok terbaru dari database.
    $data_pesanan = [];
    $total_bayar = 0;

    foreach ($pesanan as $menu_id => $jumlah) {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id, nama_menu, harga, stok
             FROM menus
             WHERE id = ?
             FOR UPDATE"
        );

        mysqli_stmt_bind_param($stmt, "i", $menu_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $menu = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$menu) {
            throw new Exception("Salah satu menu tidak ditemukan.");
        }

        if ((int)$menu['stok'] < $jumlah) {
            throw new Exception(
                "Stok " . $menu['nama_menu'] .
                " tidak mencukupi. Stok tersedia: " . $menu['stok']
            );
        }

        $harga = (int)$menu['harga'];
        $subtotal = $harga * $jumlah;

        $total_bayar += $subtotal;

        $data_pesanan[] = [
            'id' => (int)$menu['id'],
            'nama_menu' => $menu['nama_menu'],
            'harga' => $harga,
            'jumlah' => $jumlah,
            'subtotal' => $subtotal
        ];
    }

    if ($total_bayar <= 0) {
        throw new Exception("Total transaksi tidak valid.");
    }

    // Membuat kode transaksi.
    $tanggal = date('Ymd');
    $pola = "TRX-" . $tanggal . "-%";

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT COUNT(*) AS total
         FROM transaksi
         WHERE kode_transaksi LIKE ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $pola);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data_kode = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    $no_urut = (int)$data_kode['total'] + 1;

    $kode_transaksi = "TRX-" . $tanggal . "-" .
        str_pad($no_urut, 3, "0", STR_PAD_LEFT);

    // Simpan akun login dan PIC kasir.
    $user_id = (int)$_SESSION['user_id'];

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO transaksi
        (
            kode_transaksi,
            nama_pelanggan,
            user_id,
            kasir_id,
            total_bayar,
            tanggal_transaksi
        )
        VALUES (?, ?, ?, ?, ?, NOW())"
    );

    // Simpan NULL jika transaksi bukan dilakukan oleh akun Kasir.
    if ($kasir_id === null) {
        mysqli_stmt_bind_param(
            $stmt,
            "ssiii",
            $kode_transaksi,
            $nama_pelanggan,
            $user_id,
            $null_kasir,
            $total_bayar
        );

        $null_kasir = null;
    } else {
        mysqli_stmt_bind_param(
            $stmt,
            "ssiii",
            $kode_transaksi,
            $nama_pelanggan,
            $user_id,
            $kasir_id,
            $total_bayar
        );
    }

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception(
            "Gagal menyimpan transaksi: " . mysqli_stmt_error($stmt)
        );
    }

    $id_transaksi = mysqli_insert_id($koneksi);
    mysqli_stmt_close($stmt);

    // Simpan detail transaksi dan kurangi stok menu.
    foreach ($data_pesanan as $item) {

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO detail_transaksis
            (transaksi_id, menu_id, harga_satuan, jumlah, subtotal)
            VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iiiii",
            $id_transaksi,
            $item['id'],
            $item['harga'],
            $item['jumlah'],
            $item['subtotal']
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal menyimpan rincian transaksi.");
        }

        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE menus
             SET stok = stok - ?
             WHERE id = ? AND stok >= ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iii",
            $item['jumlah'],
            $item['id'],
            $item['jumlah']
        );

        if (
            !mysqli_stmt_execute($stmt) ||
            mysqli_stmt_affected_rows($stmt) !== 1
        ) {
            throw new Exception("Gagal memperbarui stok menu.");
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_commit($koneksi);

    header("Location: detail_transaksi.php?id=" . $id_transaksi);
    exit;

} catch (Throwable $e) {

    mysqli_rollback($koneksi);

    $pesan = htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    );

    echo "<script>
        alert('Transaksi gagal: {$pesan}');
        window.location='transaksi.php';
    </script>";

    exit;
}
?>
