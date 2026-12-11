
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_role(['Kasir']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pilih_kasir'])) {

    $kasir_id = filter_var(
        $_POST['kasir_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$kasir_id) {
        $error = "Silakan pilih nama kasir terlebih dahulu.";
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id, nama_kasir
             FROM daftar_kasir
             WHERE id = ? AND status = 'Aktif'
             LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "i", $kasir_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $kasir = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if ($kasir) {
            $_SESSION['kasir_id'] = (int)$kasir['id'];
            $_SESSION['nama_kasir'] = $kasir['nama_kasir'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Identitas kasir tidak ditemukan atau sudah nonaktif.";
        }
    }
}

$query = mysqli_query(
    $koneksi,
    "SELECT id, nama_kasir
     FROM daftar_kasir
     WHERE status = 'Aktif'
     ORDER BY nama_kasir ASC"
);

if (!$query) {
    die("Gagal mengambil data kasir: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pilih Kasir - Kedai Kopi Senja</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f1ed;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
}

.pilih-box {
    background: white;
    width: 390px;
    max-width: 100%;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,.08);
}

h2 {
    text-align: center;
    color: #5c4033;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 25px;
    line-height: 1.5;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background: white;
    font-size: 15px;
    margin-bottom: 18px;
}

button {
    width: 100%;
    padding: 12px;
    background: #5c4033;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    background: #402b22;
}

.error {
    background: #ffe3e3;
    color: #b00020;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
    text-align: center;
    font-size: 14px;
}

.logout {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: #8b746c;
    text-decoration: none;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="pilih-box">

    <h2>Kedai Kopi Senja</h2>

    <p class="subtitle">
        Halo, <?= nama_pengguna(); ?>!<br>
        Siapa yang sedang bertugas sebagai kasir?
    </p>

    <?php if ($error !== '') { ?>
        <div class="error">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Nama Kasir</label>

        <select name="kasir_id" required>
            <option value="">-- Pilih nama kasir --</option>

            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                <option value="<?= (int)$row['id']; ?>">
                    <?= htmlspecialchars($row['nama_kasir']); ?>
                </option>
            <?php } ?>

        </select>

        <button type="submit" name="pilih_kasir">
            Lanjut ke Dashboard
        </button>

    </form>

    <a href="logout.php" class="logout">Keluar dari akun</a>

</div>

</body>
</html>
