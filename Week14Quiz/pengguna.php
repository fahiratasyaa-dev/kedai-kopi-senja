
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_role(['Owner']);

$pesan = '';
$jenis_pesan = '';
$id_login = (int)$_SESSION['user_id'];

/* =====================================
   TAMBAH PENGGUNA
===================================== */
if (isset($_POST['tambah_pengguna'])) {

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_baru = $_POST['role'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $pesan = 'Semua kolom wajib diisi.';
        $jenis_pesan = 'error';

    } elseif (strlen($password) < 6) {
        $pesan = 'Password minimal 6 karakter.';
        $jenis_pesan = 'error';

    } elseif (!in_array($role_baru, ['Admin', 'Kasir'], true)) {
        $pesan = 'Role yang dipilih tidak valid.';
        $jenis_pesan = 'error';

    } else {

        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id FROM users WHERE username = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        $hasil_cek = mysqli_stmt_get_result($cek);
        $sudah_ada = mysqli_num_rows($hasil_cek) > 0;
        mysqli_stmt_close($cek);

        if ($sudah_ada) {
            $pesan = 'Username sudah digunakan. Pilih username lain.';
            $jenis_pesan = 'error';

        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO users (nama, username, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $nama,
                $username,
                $password_hash,
                $role_baru
            );

            if (mysqli_stmt_execute($stmt)) {
                $pesan = 'Pengguna berhasil ditambahkan.';
                $jenis_pesan = 'berhasil';
            } else {
                $pesan = 'Pengguna gagal ditambahkan.';
                $jenis_pesan = 'error';
            }

            mysqli_stmt_close($stmt);
        }
    }
}

/* =====================================
   EDIT PENGGUNA
===================================== */
if (isset($_POST['simpan_edit_pengguna'])) {

    $id_edit = (int)($_POST['id_pengguna'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_baru = $_POST['role'] ?? '';

    if ($id_edit <= 0 || $id_edit === $id_login) {
        $pesan = 'Akun yang sedang digunakan tidak dapat diedit.';
        $jenis_pesan = 'error';

    } elseif ($nama === '' || $username === '') {
        $pesan = 'Nama dan username wajib diisi.';
        $jenis_pesan = 'error';

    } elseif (!in_array($role_baru, ['Admin', 'Kasir'], true)) {
        $pesan = 'Role yang dipilih tidak valid.';
        $jenis_pesan = 'error';

    } elseif ($password !== '' && strlen($password) < 6) {
        $pesan = 'Password baru minimal 6 karakter.';
        $jenis_pesan = 'error';

    } else {

        $cek_akun = mysqli_prepare(
            $koneksi,
            "SELECT id, role FROM users WHERE id = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($cek_akun, "i", $id_edit);
        mysqli_stmt_execute($cek_akun);
        $hasil_akun = mysqli_stmt_get_result($cek_akun);
        $akun_edit = mysqli_fetch_assoc($hasil_akun);
        mysqli_stmt_close($cek_akun);

        if (!$akun_edit || $akun_edit['role'] === 'Owner') {
            $pesan = 'Akun tidak ditemukan atau tidak dapat diedit.';
            $jenis_pesan = 'error';

        } else {

            $cek_username = mysqli_prepare(
                $koneksi,
                "SELECT id FROM users
                 WHERE username = ? AND id <> ?"
            );

            mysqli_stmt_bind_param(
                $cek_username,
                "si",
                $username,
                $id_edit
            );

            mysqli_stmt_execute($cek_username);
            $hasil_username = mysqli_stmt_get_result($cek_username);
            $username_ada = mysqli_num_rows($hasil_username) > 0;
            mysqli_stmt_close($cek_username);

            if ($username_ada) {
                $pesan = 'Username sudah digunakan oleh pengguna lain.';
                $jenis_pesan = 'error';

            } else {

                if ($password !== '') {

                    $password_hash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $stmt = mysqli_prepare(
                        $koneksi,
                        "UPDATE users
                         SET nama = ?, username = ?, password = ?, role = ?
                         WHERE id = ? AND role <> 'Owner'"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssi",
                        $nama,
                        $username,
                        $password_hash,
                        $role_baru,
                        $id_edit
                    );

                } else {

                    $stmt = mysqli_prepare(
                        $koneksi,
                        "UPDATE users
                         SET nama = ?, username = ?, role = ?
                         WHERE id = ? AND role <> 'Owner'"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sssi",
                        $nama,
                        $username,
                        $role_baru,
                        $id_edit
                    );
                }

                if (mysqli_stmt_execute($stmt)) {
                    $pesan = 'Data pengguna berhasil diperbarui.';
                    $jenis_pesan = 'berhasil';
                } else {
                    $pesan = 'Data pengguna gagal diperbarui.';
                    $jenis_pesan = 'error';
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}

/* =====================================
   HAPUS PENGGUNA
===================================== */
if (isset($_POST['hapus_pengguna'])) {

    $id_hapus = (int)($_POST['id_pengguna'] ?? 0);

    if ($id_hapus <= 0 || $id_hapus === $id_login) {
        $pesan = 'Akun yang sedang digunakan tidak dapat dihapus.';
        $jenis_pesan = 'error';

    } else {

        $cek_akun = mysqli_prepare(
            $koneksi,
            "SELECT id, role FROM users WHERE id = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($cek_akun, "i", $id_hapus);
        mysqli_stmt_execute($cek_akun);
        $hasil_akun = mysqli_stmt_get_result($cek_akun);
        $akun_hapus = mysqli_fetch_assoc($hasil_akun);
        mysqli_stmt_close($cek_akun);

        if (!$akun_hapus || $akun_hapus['role'] === 'Owner') {
            $pesan = 'Akun tidak ditemukan atau tidak dapat dihapus.';
            $jenis_pesan = 'error';

        } else {

            $cek_transaksi = mysqli_prepare(
                $koneksi,
                "SELECT id FROM transaksi WHERE user_id = ? LIMIT 1"
            );

            mysqli_stmt_bind_param($cek_transaksi, "i", $id_hapus);
            mysqli_stmt_execute($cek_transaksi);
            $hasil_transaksi = mysqli_stmt_get_result($cek_transaksi);
            $punya_transaksi = mysqli_num_rows($hasil_transaksi) > 0;
            mysqli_stmt_close($cek_transaksi);

            if ($punya_transaksi) {
                $pesan = 'Akun tidak dapat dihapus karena sudah memiliki riwayat transaksi.';
                $jenis_pesan = 'error';

            } else {

                $stmt = mysqli_prepare(
                    $koneksi,
                    "DELETE FROM users
                     WHERE id = ? AND role <> 'Owner'"
                );

                mysqli_stmt_bind_param($stmt, "i", $id_hapus);

                if (
                    mysqli_stmt_execute($stmt) &&
                    mysqli_stmt_affected_rows($stmt) > 0
                ) {
                    $pesan = 'Pengguna berhasil dihapus.';
                    $jenis_pesan = 'berhasil';
                } else {
                    $pesan = 'Pengguna gagal dihapus.';
                    $jenis_pesan = 'error';
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}

/* =====================================
   AMBIL DATA PENGGUNA YANG DIEDIT
===================================== */
$edit_id = (int)($_GET['edit'] ?? 0);
$data_edit = null;

if ($edit_id > 0 && $edit_id !== $id_login) {

    $stmt_edit = mysqli_prepare(
        $koneksi,
        "SELECT id, nama, username, role
         FROM users
         WHERE id = ? AND role <> 'Owner'
         LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt_edit, "i", $edit_id);
    mysqli_stmt_execute($stmt_edit);
    $hasil_edit = mysqli_stmt_get_result($stmt_edit);
    $data_edit = mysqli_fetch_assoc($hasil_edit);
    mysqli_stmt_close($stmt_edit);
}

/* =====================================
   DAFTAR PENGGUNA
===================================== */
$query_pengguna = mysqli_query(
    $koneksi,
    "SELECT id, nama, username, role, created_at
     FROM users
     ORDER BY id ASC"
);

if (!$query_pengguna) {
    die("Gagal mengambil data pengguna: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pengguna - Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 16px;
            color: #40352f;
            background: #f8f5f0;
            margin: 28px 35px;
        }

        .identitas {
            font-size: 14px;
            letter-spacing: .5px;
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

        .menu-laporan a:hover,
        .menu-laporan a.aktif {
            color: #8e5965;
            border-bottom-color: #b9828b;
        }

        h2 {
            font-size: 25px;
            color: #49382f;
            margin: 0 0 9px;
        }

        h3 {
            color: #49382f;
            font-size: 19px;
            margin: 0 0 18px;
        }

        .deskripsi {
            color: #89776e;
            font-size: 15px;
            margin: 0 0 25px;
        }

        .form-pengguna {
            max-width: 650px;
            padding: 23px;
            background: #fffdfa;
            border: 1px solid #e8e0d9;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #65534b;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 10px 11px;
            border: 1px solid #d9cec5;
            border-radius: 3px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #40352f;
            background: white;
        }

        .catatan {
            margin-top: 7px;
            color: #89776e;
            font-size: 13px;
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

        .tombol-batal {
            background: #e9dfd7;
            color: #65534b;
            margin-left: 5px;
        }

        .tombol-batal:hover {
            background: #ded1c7;
        }

        .tombol-hapus {
            padding: 7px 10px;
            border: 1px solid #d7b9b9;
            border-radius: 3px;
            background: #fff7f7;
            color: #9a5555;
            cursor: pointer;
            font-size: 13px;
        }

        .tombol-edit {
            display: inline-block;
            padding: 7px 10px;
            border: 1px solid #d9cec5;
            border-radius: 3px;
            background: #f5eee8;
            color: #65534b;
            text-decoration: none;
            font-size: 13px;
            margin-right: 5px;
        }

        .tombol-edit:hover {
            background: #e9dfd7;
        }

        .pesan {
            max-width: 650px;
            padding: 12px 15px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .berhasil {
            color: #426b4b;
            background: #edf5ed;
            border: 1px solid #c9dfcc;
        }

        .error {
            color: #8b3f48;
            background: #f8e9e9;
            border: 1px solid #e8caca;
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

            .form-pengguna {
                padding: 17px;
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
        <a href="laporan.php">Laporan</a>
        <a href="pengguna.php" class="aktif">Kelola Pengguna</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<h2>Kelola Pengguna</h2>

<p class="deskripsi">
    Atur akun Admin dan Kasir yang dapat menggunakan aplikasi.
</p>

<?php if ($pesan !== '') { ?>
    <div class="pesan <?= $jenis_pesan === 'berhasil' ? 'berhasil' : 'error'; ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php } ?>


<?php if ($data_edit) { ?>

    <h3>Edit Pengguna</h3>

    <form method="POST" class="form-pengguna">

        <input
            type="hidden"
            name="id_pengguna"
            value="<?= (int)$data_edit['id']; ?>"
        >

        <div class="form-group">
            <label for="nama_edit">Nama Lengkap</label>
            <input
                type="text"
                id="nama_edit"
                name="nama"
                maxlength="100"
                value="<?= htmlspecialchars($data_edit['nama'], ENT_QUOTES, 'UTF-8'); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="username_edit">Username</label>
            <input
                type="text"
                id="username_edit"
                name="username"
                maxlength="50"
                value="<?= htmlspecialchars($data_edit['username'], ENT_QUOTES, 'UTF-8'); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_edit">Password Baru</label>
            <input
                type="password"
                id="password_edit"
                name="password"
                minlength="6"
                placeholder="Kosongkan jika tidak ingin mengganti"
            >
            <div class="catatan">
                Isi hanya jika ingin mengganti password.
            </div>
        </div>

        <div class="form-group">
            <label for="role_edit">Hak Akses</label>
            <select id="role_edit" name="role" required>
                <option value="Admin" <?= $data_edit['role'] === 'Admin' ? 'selected' : ''; ?>>
                    Admin
                </option>
                <option value="Kasir" <?= $data_edit['role'] === 'Kasir' ? 'selected' : ''; ?>>
                    Kasir
                </option>
            </select>
        </div>

        <button
            type="submit"
            name="simpan_edit_pengguna"
            class="tombol"
        >
            Simpan Perubahan
        </button>

        <a href="pengguna.php" class="tombol tombol-batal">
            Batal
        </a>

    </form>

<?php } else { ?>

    <h3>Tambah Pengguna</h3>

    <form method="POST" class="form-pengguna">

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input
                type="text"
                id="nama"
                name="nama"
                maxlength="100"
                placeholder="Masukkan nama lengkap"
                required
            >
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                maxlength="50"
                placeholder="Buat username"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="6"
                placeholder="Minimal 6 karakter"
                required
            >
        </div>

        <div class="form-group">
            <label for="role">Hak Akses</label>
            <select id="role" name="role" required>
                <option value="">Pilih role</option>
                <option value="Admin">Admin</option>
                <option value="Kasir">Kasir</option>
            </select>
        </div>

        <button
            type="submit"
            name="tambah_pengguna"
            class="tombol"
        >
            Simpan Pengguna
        </button>

    </form>

<?php } ?>


<h3>Daftar Pengguna</h3>

<div class="tabel-wrapper">
    <table>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Tanggal Dibuat</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($query_pengguna) > 0) {
            while ($row = mysqli_fetch_assoc($query_pengguna)) {
        ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8'); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8'); ?>
                </td>

                <td>
                    <?= $row['created_at']
                        ? date('d-m-Y', strtotime($row['created_at']))
                        : '-'; ?>
                </td>

                <td>
                    <?php if (
                        $row['role'] !== 'Owner' &&
                        (int)$row['id'] !== $id_login
                    ) { ?>

                        <a
                            href="pengguna.php?edit=<?= (int)$row['id']; ?>"
                            class="tombol-edit"
                        >
                            Edit
                        </a>

                        <form
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus akun ini?')"
                        >
                            <input
                                type="hidden"
                                name="id_pengguna"
                                value="<?= (int)$row['id']; ?>"
                            >

                            <button
                                type="submit"
                                name="hapus_pengguna"
                                class="tombol-hapus"
                            >
                                Hapus
                            </button>
                        </form>

                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
            </tr>

        <?php
            }
        } else {
        ?>

            <tr>
                <td colspan="6" style="text-align:center;">
                    Belum ada pengguna.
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
