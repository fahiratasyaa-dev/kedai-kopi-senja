
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_transaksi = (int)$_GET['id'];
$role = $_SESSION['role'];
$user_id = (int)$_SESSION['user_id'];
$kasir_id = (int)($_SESSION['kasir_id'] ?? 0);

// Ambil transaksi, akun login, dan identitas PIC kasir.
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT
        transaksi.*,
        users.role AS akun_login,
        daftar_kasir.nama_kasir AS nama_pic
     FROM transaksi
     LEFT JOIN users
        ON transaksi.user_id = users.id
     LEFT JOIN daftar_kasir
        ON transaksi.kasir_id = daftar_kasir.id
     WHERE transaksi.id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$result_t = mysqli_stmt_get_result($stmt);
$data_t = mysqli_fetch_assoc($result_t);

mysqli_stmt_close($stmt);

if (!$data_t) {
    die("Data transaksi tidak ditemukan.");
}

// Kasir hanya boleh membuka nota dengan PIC kasir miliknya.
if (
    $role === 'Kasir' &&
    (
        (int)$data_t['user_id'] !== $user_id ||
        (int)$data_t['kasir_id'] !== $kasir_id
    )
) {
    http_response_code(403);
    die("Akses ditolak. Kamu hanya dapat melihat nota transaksi milikmu sendiri.");
}

// Ambil detail menu transaksi.
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT
        detail_transaksis.*,
        menus.nama_menu
     FROM detail_transaksis
     LEFT JOIN menus
        ON detail_transaksis.menu_id = menus.id
     WHERE detail_transaksis.transaksi_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$result_d = mysqli_stmt_get_result($stmt);
$items = [];

while ($item = mysqli_fetch_assoc($result_d)) {
    $items[] = $item;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota - <?= htmlspecialchars($data_t['kode_transaksi']); ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #40352f;
            background: #f8f5f0;
            margin: 28px 18px;
        }

        .nota {
            width: 360px;
            max-width: 100%;
            margin: auto;
            padding: 24px;
            background: #fffdfa;
            border: 1px solid #e8e0d9;
        }

        .tengah {
            text-align: center;
        }

        .kanan {
            text-align: right;
        }

        .judul {
            font-size: 19px;
            font-weight: bold;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .subjudul {
            color: #89776e;
            font-size: 12px;
            line-height: 1.6;
        }

        .garis {
            border-top: 1px dashed #b9aaa0;
            margin: 15px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        td {
            padding: 5px 0;
            vertical-align: top;
        }

        .detail-item {
            border-bottom: 1px dashed #ded5ce;
            padding: 8px 0;
        }

        .total {
            font-size: 16px;
            font-weight: bold;
        }

        .ucapan {
            font-size: 12px;
            line-height: 1.7;
            color: #89776e;
        }

        .tombol-area {
            max-width: 360px;
            margin: 20px auto;
            display: flex;
            gap: 10px;
        }

        .tombol {
            flex: 1;
            display: inline-block;
            text-align: center;
            padding: 11px;
            background: #a8757e;
            color: white;
            border: none;
            border-radius: 3px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .tombol:hover {
            background: #8e5965;
        }

        .kembali {
            background: #e9dfd7;
            color: #65534b;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
                background: white;
            }

            .nota {
                width: 100%;
                max-width: none;
                border: none;
                padding: 8px;
            }

            .tombol-area {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="nota">

    <div class="tengah">
        <div class="judul">KEDAI KOPI SENJA</div>
        <div class="subjudul">
            Coffee & Eatery<br>
            Tangerang
        </div>
    </div>

    <div class="garis"></div>

    <table>
        <tr>
            <td>No. Nota</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['kode_transaksi']); ?></td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?= date('d-m-Y H:i', strtotime($data_t['tanggal_transaksi'])); ?></td>
        </tr>

        <tr>
            <td>Pelanggan</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['nama_pelanggan']); ?></td>
        </tr>

        <tr>
            <td>Akun Login</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['akun_login'] ?? '-'); ?></td>
        </tr>

        <tr>
            <td>PIC Kasir</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['nama_pic'] ?? '-'); ?></td>
        </tr>
    </table>

    <div class="garis"></div>

    <table>
        <?php foreach ($items as $item) { ?>
            <tr>
                <td colspan="2" class="detail-item">
                    <strong>
                        <?= htmlspecialchars($item['nama_menu'] ?? 'Menu sudah dihapus'); ?>
                    </strong>
                    <br>

                    <span class="subjudul">
                        <?= (int)$item['jumlah']; ?> x
                        Rp <?= number_format($item['harga_satuan'], 0, ',', '.'); ?>
                    </span>
                </td>

                <td class="kanan detail-item">
                    Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?>
                </td>
            </tr>
        <?php } ?>
    </table>

    <div class="garis"></div>

    <table>
        <tr>
            <td class="total">TOTAL</td>

            <td class="kanan total">
                Rp <?= number_format($data_t['total_bayar'], 0, ',', '.'); ?>
            </td>
        </tr>
    </table>

    <div class="garis"></div>

    <div class="tengah ucapan">
        Terima kasih sudah berkunjung!<br>
        Selamat menikmati kopi Anda ☕<br>
        Sampai jumpa kembali.
    </div>

</div>

<div class="tombol-area">

    <button type="button" class="tombol" onclick="window.print()">
        Cetak Nota
    </button>

    <?php if ($role === 'Kasir') { ?>
        <a href="transaksi.php" class="tombol kembali">
            Transaksi Baru
        </a>
    <?php } else { ?>
        <a href="riwayat.php" class="tombol kembali">
            Kembali
        </a>
    <?php } ?>

</div>

</body>
</html>
