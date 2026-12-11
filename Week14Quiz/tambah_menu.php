
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_role(['Owner', 'Admin']);

$pesan_error = '';

if (isset($_POST['simpan'])) {
    $nama_menu = trim($_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    $gambar = null;

    $kategori_valid = ['Kopi', 'Non-Kopi', 'Makanan'];

    if ($nama_menu === '' || !in_array($kategori, $kategori_valid, true) || $harga < 1 || $stok < 0) {
        $pesan_error = 'Data menu belum valid. Periksa kembali isian kamu.';
    } else {
        try {
            if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === UPLOAD_ERR_NO_FILE) {
                throw new Exception('Foto menu wajib diunggah.');
            }

            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Foto gagal diunggah.');
            }

            if ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
                throw new Exception('Ukuran foto maksimal 3 MB.');
            }

            $info_gambar = getimagesize($_FILES['gambar']['tmp_name']);

            if ($info_gambar === false) {
                throw new Exception('File yang dipilih bukan gambar.');
            }

            $tipe_gambar = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            $mime = $info_gambar['mime'];

            if (!isset($tipe_gambar[$mime])) {
                throw new Exception('Format foto harus JPG, PNG, atau WEBP.');
            }

            $folder_upload = __DIR__ . '/uploads/';

            if (!is_dir($folder_upload)) {
                mkdir($folder_upload, 0755, true);
            }

            $nama_file = 'menu_' . bin2hex(random_bytes(8)) . '.' . $tipe_gambar[$mime];
            $tujuan = $folder_upload . $nama_file;

            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                throw new Exception('Foto gagal disimpan ke folder uploads.');
            }

            $gambar = $nama_file;

            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO menus (nama_menu, gambar, kategori, harga, stok)
                 VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssii",
                $nama_menu,
                $gambar,
                $kategori,
                $harga,
                $stok
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                echo "<script>alert('Menu berhasil ditambahkan!'); window.location='menu.php';</script>";
                exit;
            }

            mysqli_stmt_close($stmt);
            if (is_file($tujuan)) {
                unlink($tujuan);
            }

            throw new Exception('Data menu gagal disimpan.');
        } catch (Throwable $e) {
            $pesan_error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Kedai Kopi Senja</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f8f5f0;
            color: #40352f;
            margin: 0;
            padding: 25px 5%;
            font-size: 15px;
        }
        .identitas { font-size: 13px; color: #806e64; margin-bottom: 20px; }
        nav {
            display: flex; flex-wrap: wrap; gap: 25px;
            border-bottom: 1px solid #d9cec4;
            margin-bottom: 30px;
        }
        nav a {
            color: #59483f; text-decoration: none;
            padding: 12px 0; font-size: 15px;
        }
        nav a:hover { color: #a66e79; }
        h2 { font-size: 24px; margin-bottom: 8px; }
        .keterangan { color: #806e64; margin-bottom: 25px; }
        .form-menu { max-width: 560px; }
        label { display: block; margin: 17px 0 7px; font-weight: bold; }
        input, select {
            width: 100%; padding: 11px;
            border: 1px solid #cfc2b8; border-radius: 4px;
            background: #fff; font-size: 15px; color: #40352f;
        }
        input[type="file"] { padding: 9px; }
        .preview {
            width: 150px; height: 120px; object-fit: cover;
            border: 1px solid #d9cec4; border-radius: 5px;
            margin-top: 12px; display: none;
        }
        .pesan {
            background: #f3e3e3; color: #873f4b;
            padding: 12px; margin-bottom: 18px; border-radius: 4px;
        }
        .aksi { display: flex; gap: 12px; margin-top: 25px; align-items: center; }
        button {
            border: 0; background: #59483f; color: white;
            padding: 11px 20px; border-radius: 4px;
            cursor: pointer; font-size: 15px;
        }
        button:hover { background: #80665a; }
        .kembali { color: #80665a; text-decoration: none; }
    </style>
</head>
<body>

<div class="identitas">FAHIRA TASYA ALIFIA | 2024804062</div>

<nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Data Menu</a>
    <a href="transaksi.php">Transaksi</a>
    <?php if (cek_role(['Owner', 'Admin'])): ?>
        <a href="riwayat.php">Riwayat Transaksi</a>
    <?php endif; ?>
    <?php if (cek_role(['Owner'])): ?>
        <a href="laporan.php">Laporan</a>
        <a href="pengguna.php">Pengguna</a>
    <?php endif; ?>
    <a href="logout.php">Logout</a>
</nav>

<h2>Tambah Menu</h2>
<p class="keterangan">Masukkan informasi menu baru untuk Kedai Kopi Senja.</p>

<?php if ($pesan_error !== ''): ?>
    <div class="pesan"><?= htmlspecialchars($pesan_error); ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="form-menu">
    <label>Nama Menu</label>
    <input type="text" name="nama_menu" required
           value="<?= htmlspecialchars($_POST['nama_menu'] ?? ''); ?>">

    <label>Kategori</label>
    <select name="kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="Kopi">Kopi</option>
        <option value="Non-Kopi">Non-Kopi</option>
        <option value="Makanan">Makanan</option>
    </select>

    <label>Harga</label>
    <input type="number" name="harga" min="1" required
           value="<?= htmlspecialchars($_POST['harga'] ?? ''); ?>">

    <label>Stok</label>
    <input type="number" name="stok" min="0" required
           value="<?= htmlspecialchars($_POST['stok'] ?? ''); ?>">

    <label>Foto Menu</label>
    <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
    <img id="preview" class="preview" alt="Preview foto menu">

    <div class="aksi">
        <button type="submit" name="simpan">Simpan Menu</button>
        <a class="kembali" href="menu.php">Kembali</a>
    </div>
</form>

<script>
document.querySelector('input[name="gambar"]').addEventListener('change', function () {
    const preview = document.getElementById('preview');

    if (this.files && this.files[0]) {
        preview.src = URL.createObjectURL(this.files[0]);
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
});
</script>

</body>
</html>
