
<?php
require_once 'koneksi.php';
require_once 'auth.php';

wajib_login();

$query_menu = mysqli_query($koneksi, "
    SELECT id, nama_menu, gambar, harga, stok
    FROM menus
    WHERE stok > 0
    ORDER BY nama_menu ASC
");

if (!$query_menu) {
    die("Gagal mengambil data menu: " . mysqli_error($koneksi));
}

$menu_list = [];

while ($row = mysqli_fetch_assoc($query_menu)) {
    $menu_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Kedai Kopi Senja</title>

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

        /* NAVBAR SAMA DENGAN INDEX */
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

        .keterangan {
            color: #89776e;
            font-size: 15px;
            margin: 0 0 25px;
        }

        label {
            font-weight: bold;
            display: inline-block;
            margin-bottom: 7px;
        }

        input, select {
            padding: 10px;
            border: 1px solid #cfc2b8;
            border-radius: 4px;
            background: white;
            color: #40352f;
            font-size: 14px;
        }

        .pelanggan {
            width: 300px;
            max-width: 100%;
        }

        .tabel-wrap {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: #fffdfa;
            min-width: 650px;
        }

        th, td {
            border: 1px solid #ded5cc;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f0e9e2;
            color: #705b52;
        }

        .pilihan-menu {
            min-width: 220px;
            width: 100%;
        }

        .gambar-preview {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #e2d8ce;
            display: none;
            margin-top: 7px;
        }

        .gambar-kosong {
            width: 65px;
            height: 55px;
            display: none;
            background: #f0ebe5;
            color: #8a7b71;
            font-size: 10px;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            margin-top: 7px;
        }

        .angka {
            width: 110px;
        }

        .tombol {
            border: 0;
            border-radius: 4px;
            padding: 10px 16px;
            cursor: pointer;
            font-size: 14px;
        }

        .tambah {
            background: #e9ded4;
            color: #59483f;
            margin-top: 15px;
        }

        .hapus {
            background: #f0e3e1;
            color: #8b4e51;
        }

        .simpan {
            background: #59483f;
            color: white;
            margin-top: 20px;
        }

        .tombol:hover {
            opacity: .85;
        }

        .total {
            margin-top: 25px;
            font-size: 17px;
        }

        .total input {
            font-weight: bold;
            font-size: 17px;
            width: 200px;
        }

        .info {
            color: #806e64;
            margin-top: 20px;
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
        <a href="transaksi.php" class="aktif">Transaksi</a>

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

<h2>Transaksi Kedai Kopi Senja</h2>

<p class="keterangan">
    Pilih menu yang dipesan pelanggan dan masukkan jumlahnya.
</p>

<?php if (count($menu_list) > 0): ?>

<form action="proses_transaksi.php" method="POST" id="form-transaksi">

    <label>Nama Pelanggan</label><br>

    <input
        class="pelanggan"
        type="text"
        name="nama_pelanggan"
        placeholder="Masukkan nama pelanggan"
        required
    >

    <div class="tabel-wrap">
        <table id="tabel-transaksi">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Foto</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="isi-transaksi"></tbody>
        </table>
    </div>

    <button type="button" class="tombol tambah" onclick="tambahBaris()">
        + Tambah Menu
    </button>

    <div class="total">
        <label>Total Bayar:</label><br>

        <input type="text" id="total_tampilan" value="Rp 0" readonly>

        <input
            type="hidden"
            id="total_bayar"
            name="total_bayar"
            value="0"
        >
    </div>

    <button type="submit" name="simpan_transaksi" class="tombol simpan">
        Simpan Transaksi
    </button>

</form>

<?php else: ?>

<p class="info">
    Belum ada menu yang tersedia atau stok semua menu sedang habis.
</p>

<?php endif; ?>

<script>
const daftarMenu = <?= json_encode(
    $menu_list,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
); ?>;

function formatRupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

function tambahBaris() {
    const tbody = document.getElementById('isi-transaksi');
    const row = document.createElement('tr');

    row.innerHTML = `
        <td>
            <select name="menu_id[]" class="pilihan-menu" required>
                <option value="">-- Pilih Menu --</option>
            </select>
        </td>
        <td>
            <img class="gambar-preview" alt="Foto menu">
            <div class="gambar-kosong">Tanpa foto</div>
        </td>
        <td>
            <input type="text" class="angka harga" value="Rp 0" readonly>
        </td>
        <td>
            <input type="number" name="jumlah[]" class="angka jumlah"
                   min="1" value="1" required>
        </td>
        <td>
            <input type="text" class="angka subtotal" value="Rp 0" readonly>
        </td>
        <td>
            <button type="button" class="tombol hapus">Hapus</button>
        </td>
    `;

    const select = row.querySelector('.pilihan-menu');

    daftarMenu.forEach(menu => {
        const option = document.createElement('option');
        option.value = menu.id;
        option.textContent = `${menu.nama_menu} (Stok: ${menu.stok})`;
        option.dataset.harga = menu.harga;
        option.dataset.stok = menu.stok;
        option.dataset.gambar = menu.gambar || '';
        select.appendChild(option);
    });

    select.addEventListener('change', function () {
        updateBaris(row);
    });

    row.querySelector('.jumlah').addEventListener('input', function () {
        updateBaris(row);
    });

    row.querySelector('.hapus').addEventListener('click', function () {
        row.remove();
        hitungTotal();
    });

    tbody.appendChild(row);
}

function updateBaris(row) {
    const select = row.querySelector('.pilihan-menu');
    const option = select.options[select.selectedIndex];
    const harga = Number(option.dataset.harga || 0);
    const stok = Number(option.dataset.stok || 0);
    const jumlahInput = row.querySelector('.jumlah');

    jumlahInput.max = stok;

    let jumlah = Number(jumlahInput.value || 0);

    if (jumlah > stok) {
        jumlah = stok;
        jumlahInput.value = stok;
    }

    if (jumlah < 1 && jumlahInput.value !== '') {
        jumlah = 1;
        jumlahInput.value = 1;
    }

    row.querySelector('.harga').value = formatRupiah(harga);
    row.querySelector('.subtotal').value = formatRupiah(harga * jumlah);

    const gambar = row.querySelector('.gambar-preview');
    const gambarKosong = row.querySelector('.gambar-kosong');

    if (option.dataset.gambar) {
        gambar.src = 'uploads/' + encodeURIComponent(option.dataset.gambar);
        gambar.style.display = 'block';
        gambarKosong.style.display = 'none';
    } else {
        gambar.removeAttribute('src');
        gambar.style.display = 'none';
        gambarKosong.style.display = 'flex';
    }

    hitungTotal();
}

function hitungTotal() {
    let total = 0;

    document.querySelectorAll('#isi-transaksi tr').forEach(row => {
        const select = row.querySelector('.pilihan-menu');
        const option = select.options[select.selectedIndex];

        const harga = Number(option.dataset.harga || 0);
        const jumlah = Number(row.querySelector('.jumlah').value || 0);

        total += harga * jumlah;
    });

    document.getElementById('total_bayar').value = total;
    document.getElementById('total_tampilan').value = formatRupiah(total);
}

<?php if (count($menu_list) > 0): ?>

document.getElementById('form-transaksi').addEventListener('submit', function(event) {
    const baris = document.querySelectorAll('#isi-transaksi tr');

    if (baris.length === 0) {
        event.preventDefault();
        alert('Tambahkan minimal satu menu ke transaksi.');
        return;
    }

    let valid = true;

    baris.forEach(row => {
        const select = row.querySelector('.pilihan-menu');
        const option = select.options[select.selectedIndex];
        const jumlah = Number(row.querySelector('.jumlah').value || 0);
        const stok = Number(option.dataset.stok || 0);

        if (!select.value || jumlah < 1 || jumlah > stok) {
            valid = false;
        }
    });

    if (!valid) {
        event.preventDefault();
        alert('Periksa kembali pilihan menu dan jumlah pesanan.');
    }
});

tambahBaris();

<?php endif; ?>
</script>

</body>
</html>
