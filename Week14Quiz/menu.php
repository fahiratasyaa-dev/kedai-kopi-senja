
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_login();

$query = mysqli_query($koneksi, "SELECT * FROM menus ORDER BY id ASC");

if (!$query) {
    die("Gagal mengambil data menu: " . mysqli_error($koneksi));
}

$daftar_menu = [];

while ($row = mysqli_fetch_assoc($query)) {
    $daftar_menu[] = $row;
}

$total_menu = count($daftar_menu);
$total_stok = 0;

foreach ($daftar_menu as $menu) {
    $total_stok += (int) $menu['stok'];
}

$kategori_menu = ['Kopi', 'Non-Kopi', 'Makanan'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu - Kedai Kopi Senja</title>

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

        .judul-halaman {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h2 {
            font-size: 25px;
            margin: 0 0 8px;
            font-weight: 600;
        }

        .keterangan {
            color: #806e64;
            margin: 0;
            line-height: 1.5;
        }

        .tambah {
            display: inline-block;
            padding: 10px 16px;
            background: #59483f;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }

        .tambah:hover {
            background: #80665a;
        }

        .ringkasan {
            display: flex;
            gap: 35px;
            padding: 17px 0;
            margin-bottom: 28px;
            border-top: 1px solid #e3d9cf;
            border-bottom: 1px solid #e3d9cf;
        }

        .ringkasan-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .ringkasan-item span {
            font-size: 12px;
            color: #806e64;
        }

        .ringkasan-item strong {
            font-size: 19px;
            font-weight: 600;
        }

        .bagian-menu {
            margin-bottom: 35px;
        }

        .judul-kategori {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .judul-kategori h3 {
            font-size: 18px;
            margin: 0;
            font-weight: 600;
        }

        .jumlah-kategori {
            color: #927e72;
            font-size: 12px;
        }

        .grid-menu {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .menu-item {
            background: #fff;
            border: 1px solid #e5ddd5;
            border-radius: 6px;
            overflow: hidden;
            min-width: 0;
        }

        .area-foto {
            width: 100%;
            height: 175px;
            background: #eee8e1;
            overflow: hidden;
        }

        .foto-menu {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.25s ease;
        }

        .menu-item:hover .foto-menu {
            transform: scale(1.035);
        }

        .tanpa-foto {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8a7b71;
            font-size: 12px;
        }

        .isi-menu {
            padding: 14px;
        }

        .nama-menu {
            font-size: 15px;
            font-weight: 600;
            margin: 0 0 7px;
            line-height: 1.4;
        }

        .kategori-label {
            color: #987b79;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .info-menu {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding-top: 11px;
            border-top: 1px solid #eee8e1;
        }

        .harga-menu {
            font-size: 15px;
            font-weight: 600;
            color: #59483f;
        }

        .stok-menu {
            font-size: 12px;
            color: #806e64;
            white-space: nowrap;
        }

        .stok-habis {
            color: #b45f5f;
        }

        .aksi {
            display: flex;
            gap: 15px;
            margin-top: 13px;
            padding-top: 10px;
            border-top: 1px solid #eee8e1;
        }

        .aksi a {
            color: #80665a;
            text-decoration: none;
            font-size: 12px;
        }

        .aksi a:hover {
            color: #a66e79;
            text-decoration: underline;
        }

        .kosong {
            text-align: center;
            padding: 50px 15px;
            color: #806e64;
            background: #fff;
            border: 1px solid #e5ddd5;
            border-radius: 6px;
        }

        @media (max-width: 1000px) {
            .grid-menu {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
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

            .grid-menu {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .area-foto {
                height: 145px;
            }

            .isi-menu {
                padding: 11px;
            }

            .nama-menu {
                font-size: 14px;
            }

            .harga-menu {
                font-size: 13px;
            }

            .ringkasan {
                gap: 25px;
            }
        }

        @media (max-width: 380px) {
            .grid-menu {
                grid-template-columns: 1fr;
            }

            .area-foto {
                height: 190px;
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
        <a href="menu.php" class="aktif">Data Menu</a>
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

<div class="judul-halaman">
    <div>
        <h2>Menu Kedai Kopi Senja</h2>
        <p class="keterangan">
            Pilihan minuman dan makanan yang tersedia.
        </p>
    </div>

    <?php if (cek_role(['Owner', 'Admin'])) { ?>
        <a class="tambah" href="tambah_menu.php">+ Tambah Menu</a>
    <?php } ?>
</div>

<div class="ringkasan">
    <div class="ringkasan-item">
        <span>Total Menu</span>
        <strong><?= $total_menu; ?> Menu</strong>
    </div>

    <div class="ringkasan-item">
        <span>Total Stok</span>
        <strong><?= number_format($total_stok, 0, ',', '.'); ?> Item</strong>
    </div>
</div>

<?php if ($total_menu > 0) { ?>

    <?php foreach ($kategori_menu as $kategori) { ?>

        <?php
        $menu_kategori = array_filter($daftar_menu, function ($menu) use ($kategori) {
            return $menu['kategori'] === $kategori;
        });

        if (count($menu_kategori) === 0) {
            continue;
        }
        ?>

        <section class="bagian-menu">

            <div class="judul-kategori">
                <h3><?= htmlspecialchars($kategori); ?></h3>
                <span class="jumlah-kategori">
                    <?= count($menu_kategori); ?> menu
                </span>
            </div>

            <div class="grid-menu">

                <?php foreach ($menu_kategori as $row) { ?>

                    <?php
                    $nama_file = !empty($row['gambar'])
                        ? basename($row['gambar'])
                        : '';

                    $file_gambar = $nama_file !== ''
                        ? __DIR__ . '/uploads/' . $nama_file
                        : '';

                    $stok = (int) $row['stok'];
                    ?>

                    <div class="menu-item">

                        <div class="area-foto">

                            <?php if ($file_gambar && is_file($file_gambar)) { ?>

                                <img
                                    class="foto-menu"
                                    src="uploads/<?= rawurlencode($nama_file); ?>"
                                    alt="<?= htmlspecialchars($row['nama_menu']); ?>"
                                    loading="lazy"
                                >

                            <?php } else { ?>

                                <div class="tanpa-foto">
                                    Foto belum tersedia
                                </div>

                            <?php } ?>

                        </div>

                        <div class="isi-menu">

                            <h4 class="nama-menu">
                                <?= htmlspecialchars($row['nama_menu']); ?>
                            </h4>

                            <div class="kategori-label">
                                <?= htmlspecialchars($row['kategori']); ?>
                            </div>

                            <div class="info-menu">

                                <span class="harga-menu">
                                    Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                                </span>

                                <span class="stok-menu <?= $stok <= 0 ? 'stok-habis' : ''; ?>">
                                    <?= $stok <= 0 ? 'Habis' : 'Stok: ' . $stok; ?>
                                </span>

                            </div>

                            <?php if (cek_role(['Owner', 'Admin'])) { ?>

                                <div class="aksi">
                                    <a href="edit_menu.php?id=<?= (int) $row['id']; ?>">
                                        Edit
                                    </a>

                                    <a
                                        href="hapus_menu.php?id=<?= (int) $row['id']; ?>"
                                        onclick="return confirm('Yakin ingin menghapus menu ini?')"
                                    >
                                        Hapus
                                    </a>
                                </div>

                            <?php } ?>

                        </div>
                    </div>

                <?php } ?>

            </div>
        </section>

    <?php } ?>

<?php } else { ?>

    <div class="kosong">
        Belum ada menu yang tersedia.
    </div>

<?php } ?>

</body>
</html>
