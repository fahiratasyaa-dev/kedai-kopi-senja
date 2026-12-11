
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_role(['Owner', 'Admin']);

$query = mysqli_query(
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
     ORDER BY transaksi.tanggal_transaksi DESC"
);

if (!$query) {
    die("Gagal mengambil riwayat transaksi: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Kedai Kopi Senja</title>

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

        .tabel-wrapper {
            max-width: 1100px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fffdfa;
            min-width: 850px;
        }

        th, td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid #e8e0d9;
            font-size: 14px;
            white-space: nowrap;
        }

        th {
            color: #705b52;
            background-color: #f0e9e2;
            font-weight: bold;
        }

        td {
            color: #51443d;
        }

        td a {
            color: #98636d;
            text-decoration: none;
        }

        td a:hover {
            text-decoration: underline;
        }

        .kosong {
            text-align: center;
            color: #89776e;
            padding: 22px;
        }

        .footer {
            max-width: 1100px;
            margin-top: 55px;
            padding-top: 15px;
            border-top: 1px solid #ded5ce;
            color: #9a8980;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            body {
                margin: 18px;
            }

            .daftar-menu {
                gap: 17px;
            }

            .menu-laporan a {
                font-size: 14px;
            }

            th, td {
                padding: 9px;
                font-size: 13px;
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
        <a href="riwayat.php" class="aktif">Riwayat Transaksi</a>

        <?php if (cek_role(['Owner'])) { ?>
            <a href="laporan.php">Laporan</a>
            <a href="pengguna.php">Kelola Pengguna</a>
        <?php } ?>

        <a href="logout.php">Logout</a>
    </div>
</div>

<h2>Riwayat Transaksi</h2>

<p class="deskripsi">
    Daftar transaksi yang pernah dilakukan di Kedai Kopi Senja.
</p>

<div class="tabel-wrapper">
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Akun Login</th>
                <th>PIC Kasir</th>
                <th>Total Bayar</th>
                <th>Tanggal Transaksi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;

            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?= htmlspecialchars($row['kode_transaksi']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['nama_pelanggan']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['akun_login'] ?? '-'); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['nama_pic'] ?? '-'); ?>
                </td>

                <td>
                    Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?>
                </td>

                <td>
                    <?= date('d-m-Y H:i', strtotime($row['tanggal_transaksi'])); ?>
                </td>

                <td>
                    <a href="detail_transaksi.php?id=<?= (int)$row['id']; ?>">
                        Lihat Detail / Cetak Nota
                    </a>
                </td>
            </tr>

            <?php
                }
            } else {
            ?>

            <tr>
                <td colspan="8" class="kosong">
                    Belum ada transaksi.
                </td>
            </tr>

            <?php } ?>
        </tbody>
    </table>
</div>

<div class="footer">
    Kedai Kopi Senja
</div>

</body>
</html>
