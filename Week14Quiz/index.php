
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_login();

$role = $_SESSION['role'];
$user_id = (int)$_SESSION['user_id'];
$kasir_id = (int)($_SESSION['kasir_id'] ?? 0);

if ($role === 'Owner') {
    $sapaan = "Hey, Boss! 👋";
    $deskripsi = "Semua aktivitas Kedai Kopi Senja ada di sini.";
} elseif ($role === 'Admin') {
    $sapaan = "Hey, Admin! ✨";
    $deskripsi = "Yuk, cek dan kelola operasional kedai hari ini.";
} else {
    $sapaan = "Hey, " . nama_pic_kasir() . "! 👋";
    $deskripsi = "Selamat bertugas! Siap melayani pelanggan hari ini?";
}

$query_menu = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM menus"
);
$data_menu = mysqli_fetch_assoc($query_menu);

if ($role === 'Kasir') {
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT COUNT(*) AS total FROM transaksi WHERE kasir_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $kasir_id);
    mysqli_stmt_execute($stmt);
    $query_transaksi = mysqli_stmt_get_result($stmt);
    $data_transaksi = mysqli_fetch_assoc($query_transaksi);
    mysqli_stmt_close($stmt);
} else {
    $query_transaksi = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS total FROM transaksi"
    );
    $data_transaksi = mysqli_fetch_assoc($query_transaksi);
}

$data_pendapatan = ['total' => 0];

if ($role === 'Owner') {
    $query_pendapatan = mysqli_query(
        $koneksi,
        "SELECT SUM(total_bayar) AS total FROM transaksi"
    );
    $data_pendapatan = mysqli_fetch_assoc($query_pendapatan);
}

$query_terbaru = null;

if ($role === 'Owner' || $role === 'Admin') {
    $query_terbaru = mysqli_query(
        $koneksi,
        "SELECT
            transaksi.*,
            users.nama AS akun_login,
            daftar_kasir.nama_kasir AS nama_pic
         FROM transaksi
         LEFT JOIN users ON transaksi.user_id = users.id
         LEFT JOIN daftar_kasir ON transaksi.kasir_id = daftar_kasir.id
         ORDER BY transaksi.id DESC
         LIMIT 5"
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kedai Kopi Senja</title>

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

        .sapaan {
            margin-bottom: 32px;
        }

        .sapaan h2 {
            font-size: 27px;
            color: #49382f;
            margin: 0 0 10px;
        }

        .sapaan p {
            color: #89776e;
            font-size: 15px;
            margin: 0;
        }

        .statistik {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 38px;
        }

        .stat-item {
            flex: 1;
            min-width: 200px;
            padding: 20px 22px;
            background-color: #fffdfa;
            border: 1px solid #e8e0d9;
            border-radius: 5px;
        }

        .stat-item p {
            margin: 0 0 12px;
            color: #89776e;
            font-size: 14px;
        }

        .stat-item h3 {
            margin: 0;
            font-size: 25px;
            color: #49382f;
        }

        .judul-bagian {
            font-size: 20px;
            color: #49382f;
            margin: 0 0 18px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 1100px;
            background-color: #fffdfa;
        }

        th, td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid #e8e0d9;
            font-size: 14px;
        }

        th {
            color: #705b52;
            background-color: #f0e9e2;
            font-weight: bold;
        }

        td {
            color: #51443d;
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

            .sapaan h2 {
                font-size: 23px;
            }

            .stat-item {
                min-width: 100%;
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
        <a href="index.php" class="aktif">Home</a>
        <a href="menu.php">Data Menu</a>
        <a href="transaksi.php">Transaksi</a>

        <?php if (cek_role(['Owner', 'Admin'])) { ?>
            <a href="riwayat.php">Riwayat Transaksi</a>
        <?php } ?>

        <?php if (cek_role(['Owner'])) { ?>
            <a href="laporan.php">Laporan</a>
            <a href="pengguna.php">Kelola Pengguna</a>
        <?php } ?>

        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="sapaan">
    <h2><?= $sapaan; ?></h2>
    <p><?= $deskripsi; ?></p>
</div>

<div class="statistik">

    <div class="stat-item">
        <p>Total Menu</p>
        <h3><?= $data_menu['total']; ?></h3>
    </div>

    <div class="stat-item">
        <p>
            <?= ($role === 'Kasir') ? 'Transaksi Saya' : 'Total Transaksi'; ?>
        </p>
        <h3><?= $data_transaksi['total']; ?></h3>
    </div>

    <?php if ($role === 'Owner') { ?>
        <div class="stat-item">
            <p>Total Pendapatan</p>
            <h3>
                Rp <?= number_format($data_pendapatan['total'] ?? 0, 0, ',', '.'); ?>
            </h3>
        </div>
    <?php } ?>

</div>

<?php if ($role === 'Owner' || $role === 'Admin') { ?>

    <h3 class="judul-bagian">Transaksi Terbaru</h3>

    <table>
        <tr>
            <th>No.</th>
            <th>Kode Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Akun Login</th>
            <th>PIC Kasir</th>
            <th>Total Bayar</th>
            <th>Tanggal</th>
        </tr>

        <?php
        $no = 1;

        if ($query_terbaru && mysqli_num_rows($query_terbaru) > 0) {
            while ($row = mysqli_fetch_assoc($query_terbaru)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['kode_transaksi']); ?></td>
            <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
            <td><?= htmlspecialchars($row['akun_login'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($row['nama_pic'] ?? '-'); ?></td>
            <td>
                Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?>
            </td>
            <td><?= htmlspecialchars($row['tanggal_transaksi']); ?></td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="7" class="kosong">
                Belum ada transaksi.
            </td>
        </tr>

        <?php } ?>
    </table>

<?php } ?>

<div class="footer">
    Kedai Kopi Senja
</div>

</body>
</html>
