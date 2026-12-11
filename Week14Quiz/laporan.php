
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_role(['Owner']);

$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

$pesan_error = '';

if (($tanggal_awal === '') !== ($tanggal_akhir === '')) {
    $pesan_error = "Isi tanggal awal dan tanggal akhir untuk menggunakan filter.";
} elseif ($tanggal_awal !== '' && $tanggal_awal > $tanggal_akhir) {
    $pesan_error = "Tanggal awal tidak boleh melewati tanggal akhir.";
} elseif (
    ($tanggal_awal !== '' && !DateTime::createFromFormat('Y-m-d', $tanggal_awal)) ||
    ($tanggal_akhir !== '' && !DateTime::createFromFormat('Y-m-d', $tanggal_akhir))
) {
    $pesan_error = "Format tanggal tidak valid.";
}

$data_laporan = [];
$total_transaksi = 0;
$total_pendapatan = 0;

$sql = "SELECT
            transaksi.*,
            users.role AS akun_login,
            daftar_kasir.nama_kasir AS nama_pic
        FROM transaksi
        LEFT JOIN users
            ON transaksi.user_id = users.id
        LEFT JOIN daftar_kasir
            ON transaksi.kasir_id = daftar_kasir.id";

if ($pesan_error === '') {

    if ($tanggal_awal !== '' && $tanggal_akhir !== '') {
        $sql .= " WHERE DATE(transaksi.tanggal_transaksi) BETWEEN ? AND ?";
    }

    $sql .= " ORDER BY transaksi.tanggal_transaksi DESC";

    if ($tanggal_awal !== '' && $tanggal_akhir !== '') {
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $tanggal_awal, $tanggal_akhir);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        } else {
            die("Gagal menyiapkan laporan: " . mysqli_error($koneksi));
        }
    } else {
        $result = mysqli_query($koneksi, $sql);

        if (!$result) {
            die("Gagal mengambil data laporan: " . mysqli_error($koneksi));
        }
    }

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data_laporan[] = $row;
            $total_transaksi++;
            $total_pendapatan += (int)$row['total_bayar'];
        }
    }

    if (isset($stmt)) {
        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 16px;
            color: #40352f;
            background-color: #f8f5f0;
            margin: 28px 35px;
        }

        .identitas {
            font-size: 14px;
            letter-spacing: 0.5px;
            color: #8b746c;
            margin-bottom: 22px;
        }

        .menu-laporan {
            max-width: 1100px;
            margin-bottom: 38px;
        }

        .daftar-menu {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 28px;
            border-bottom: 1px solid #ded5ce;
        }

        .menu-laporan a {
            display: inline-block;
            padding: 13px 1px;
            margin-bottom: -1px;
            color: #65534b;
            text-decoration: none;
            font-size: 15px;
            border-bottom: 2px solid transparent;
        }

        .menu-laporan a:hover {
            color: #a66f79;
            border-bottom-color: #b9828b;
        }

        .menu-laporan a.aktif {
            color: #8e5965;
            border-bottom-color: #b9828b;
        }

        h2 {
            font-size: 25px;
            color: #49382f;
            margin: 0 0 9px;
        }

        .deskripsi {
            color: #89776e;
            font-size: 15px;
            margin: 0 0 25px;
        }

        .filter {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 15px;
            padding: 20px;
            max-width: 1100px;
            background: #fffdfa;
            border: 1px solid #e8e0d9;
            margin-bottom: 25px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #65534b;
        }

        input {
            padding: 10px;
            border: 1px solid #d9cec5;
            border-radius: 3px;
            font-family: Arial, sans-serif;
            color: #40352f;
        }

        .tombol {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 3px;
            background: #a8757e;
            color: white;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .tombol:hover {
            background: #8e5965;
        }

        .reset {
            background: #e9dfd7;
            color: #65534b;
        }

        .reset:hover {
            background: #ded1c7;
        }

        .ringkasan {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
            max-width: 1100px;
        }

        .ringkasan-item {
            flex: 1;
            min-width: 200px;
            padding: 20px;
            background: #fffdfa;
            border: 1px solid #e8e0d9;
        }

        .ringkasan-item p {
            margin: 0 0 10px;
            color: #89776e;
            font-size: 14px;
        }

        .ringkasan-item h3 {
            margin: 0;
            color: #49382f;
            font-size: 23px;
        }

        .tabel-wrapper {
            max-width: 1100px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fffdfa;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e8e0d9;
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }

        th {
            background: #f0e9e2;
            color: #705b52;
        }

        .kosong {
            text-align: center;
            color: #89776e;
            padding: 22px;
        }

        .pesan-error {
            max-width: 1100px;
            padding: 12px 15px;
            margin-bottom: 18px;
            color: #8b3f48;
            background: #f8e9e9;
            border: 1px solid #e8caca;
        }

        .footer {
            max-width: 1100px;
            margin-top: 55px;
            padding-top: 15px;
            border-top: 1px solid #ded5ce;
            color: #9a8980;
            font-size: 13px;
        }

        @media print {
            body {
                background: white;
                margin: 10px;
            }

            .menu-laporan,
            .filter,
            .footer {
                display: none;
            }

            .ringkasan-item {
                border: 1px solid #ccc;
            }

            table {
                background: white;
            }
        }

        @media (max-width: 700px) {
            body {
                margin: 18px;
            }

            .daftar-menu {
                gap: 17px;
            }

            .filter-group {
                width: 100%;
            }

            .filter-group input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="identitas">
    FAHIRA TASYA ALIFIA &nbsp; | &nbsp; 2024804062
</div>

<div class="menu-laporan">
    <div class="daftar-menu">
        <a href="index.php">Home</a>
        <a href="menu.php">Data Menu</a>
        <a href="transaksi.php">Transaksi</a>
        <a href="riwayat.php">Riwayat Transaksi</a>
        <a href="laporan.php" class="aktif">Laporan</a>
        <a href="pengguna.php">Kelola Pengguna</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<h2>Laporan Transaksi</h2>
<p class="deskripsi">
    Ringkasan transaksi dan pendapatan Kedai Kopi Senja.
</p>

<form method="GET" class="filter">

    <div class="filter-group">
        <label for="tanggal_awal">Tanggal Awal</label>
        <input
            type="date"
            id="tanggal_awal"
            name="tanggal_awal"
            value="<?= htmlspecialchars($tanggal_awal, ENT_QUOTES, 'UTF-8'); ?>"
        >
    </div>

    <div class="filter-group">
        <label for="tanggal_akhir">Tanggal Akhir</label>
        <input
            type="date"
            id="tanggal_akhir"
            name="tanggal_akhir"
            value="<?= htmlspecialchars($tanggal_akhir, ENT_QUOTES, 'UTF-8'); ?>"
        >
    </div>

    <button type="submit" class="tombol">Tampilkan</button>

    <a href="laporan.php" class="tombol reset">Reset</a>

    <button
        type="button"
        class="tombol"
        onclick="window.print()"
    >
        Cetak Laporan
    </button>

</form>

<?php if ($pesan_error !== '') { ?>
    <div class="pesan-error">
        <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php } ?>

<div class="ringkasan">

    <div class="ringkasan-item">
        <p>Jumlah Transaksi</p>
        <h3><?= $total_transaksi; ?></h3>
    </div>

    <div class="ringkasan-item">
        <p>Total Pendapatan</p>
        <h3>
            Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?>
        </h3>
    </div>

</div>

<div class="tabel-wrapper">
    <table>
        <tr>
            <th>No.</th>
            <th>Kode Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>PIC Kasir</th>
            <th>Total Bayar</th>
            <th>Tanggal Transaksi</th>
        </tr>

        <?php if (count($data_laporan) > 0) { ?>

            <?php foreach ($data_laporan as $index => $row) { ?>
                <tr>
                    <td><?= $index + 1; ?></td>

                    <td>
                        <?= htmlspecialchars($row['kode_transaksi'], ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama_pic'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        <?= date('d-m-Y H:i', strtotime($row['tanggal_transaksi'])); ?>
                    </td>
                </tr>
            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="6" class="kosong">
                    Tidak ada data transaksi.
                </td>
            </tr>

        <?php } ?>

    </table>
</div>

<div class="footer">
    Kedai Kopi Senja
</div>

</body>
</html>
