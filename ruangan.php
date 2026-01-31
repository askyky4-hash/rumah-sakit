<?php
include "../databes/koneksi.php";

/* ================= TAMBAH DATA ================= */
if (isset($_POST['tambah'])) {
    $id   = $_POST['id_ruang'];
    $nama = $_POST['nama_ruangan'];
    $tipe = $_POST['tipe'];

    mysqli_query($conn, "INSERT INTO ruangan (id_ruang, nama_ruangan, tipe)
                         VALUES ('$id','$nama','$tipe')");
    header("Location: ruangan.php");
    exit;
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM ruangan WHERE id_ruang='$id'");
    header("Location: ruangan.php");
    exit;
}

/* ================= AMBIL DATA EDIT ================= */
$edit = false;
$dataEdit = [];

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = true;
    $q = mysqli_query($conn, "SELECT * FROM ruangan WHERE id_ruang='$id'");
    $dataEdit = mysqli_fetch_assoc($q);
}

/* ================= UPDATE DATA ================= */
if (isset($_POST['update'])) {
    $id   = $_POST['id_ruang'];
    $nama = $_POST['nama_ruangan'];
    $tipe = $_POST['tipe'];

    mysqli_query($conn, "UPDATE ruangan SET
        nama_ruangan='$nama',
        tipe='$tipe'
        WHERE id_ruang='$id'");

    header("Location: ruangan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ruangan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffd9e6;
            color: #5a2b5a;
            margin: 0;
        }
        .layout {
            display: flex;
            min-height: 100vh;
        }
        aside.sidebar {
            background-color: #f8c2d1;
            width: 220px;
            padding: 20px;
        }
        aside.sidebar h2 {
            margin-bottom: 30px;
        }
        aside.sidebar ul {
            list-style: none;
            padding: 0;
        }
        aside.sidebar ul li {
            margin: 15px 0;
        }
        aside.sidebar ul li a {
            text-decoration: none;
            color: #5a2b5a;
            font-weight: bold;
        }
        aside.sidebar ul li a.active {
            background-color: #f7a8c3;
            padding: 6px 10px;
            border-radius: 6px;
        }
        main.main {
            flex: 1;
            padding: 30px;
        }
        .card {
            background: #fce4ec;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }
        input, button {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #cc99bb;
            margin-right: 10px;
        }
        button {
            background: #8b2d8b;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #6a1b6a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #e0b0e0;
        }
        th {
            background: #f4c7db;
        }
        a {
            color: #8b2d8b;
            font-weight: bold;
            text-decoration: none;
            margin-right: 10px;
        }
    </style>
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="logo">📊 CRUD System</h2>

        <ul class="menu">
            <li>
                <a href="../index/dashboard.php" class="active">🏠 Dashboard</a>
            </li>

            <p class="menu-title">Master Data</p>

            <li>
                <a href="../master/asuransi.php">🏥 Data Asuransi</a>
            </li>
            <li>
                <a href="../master/obat.php">💊 Data Obat</a>
            </li>
            <li>
                <a href="../master/dokter.php">👨‍⚕️ Data Dokter</a>
            </li>
            <li>
                <a href="../master/pasien.php">😷 Data Pasien</a>
            </li>
            <li>
                <a href="../master/petugas.php">👷 Data Petugas</a>
            </li>
            <li>
                <a href="../master/poli.php">📋 Data Poli</a>
            </li>
            <li>
                <a href="../master/ruangan.php">🛏️ Data Ruangan</a>
            </li>
            <li> <a href="../master/tindakan.php"> ⚕️Tindakan</a></li>

            <p class="menu-title">Transaksi</p>
            <li><a href="../transaksi/transaksi_pendaftaran.php">transaksi pendaftaran</a></li>
            <li><a href="../transaksi/transaksi_pembayaran.php">transaksi pembayaran</a></li>
            <li><a href="../transaksi/transaksi_periksa.php">transaksi periksa</a></li>
            <li><a href="../transaksi/rawat_inap.php">rawat inap</a></li>
            <li><a href="../transaksi/resep.php">transaksi resep</a></li>
        </ul>
    </aside>

<!-- MAIN -->
<main class="main">

    <div class="card">
        <h2><?= $edit ? "✏️ Edit Ruangan" : "➕ Tambah Ruangan"; ?></h2>

        <form method="post">
            <input type="text" name="id_ruang" placeholder="ID Ruang (R001)"
                   value="<?= $edit ? $dataEdit['id_ruang'] : '' ?>" required
                   <?= $edit ? 'readonly' : '' ?>>

            <input type="text" name="nama_ruangan" placeholder="Nama Ruangan"
                   value="<?= $edit ? $dataEdit['nama_ruangan'] : '' ?>" required>

            <input type="text" name="tipe" placeholder="Tipe (VIP / Kelas 1)"
                   value="<?= $edit ? $dataEdit['tipe'] : '' ?>" required>

            <?php if ($edit) { ?>
                <button type="submit" name="update">Update</button>
                <a href="ruangan.php">Batal</a>
            <?php } else { ?>
                <button type="submit" name="tambah">Tambah</button>
            <?php } ?>
        </form>
    </div>

    <div class="card">
        <h2>📋 Daftar Ruangan</h2>

        <table>
            <tr>
                <th>ID Ruang</th>
                <th>Nama Ruangan</th>
                <th>Tipe</th>
                <th>Aksi</th>
            </tr>

            <?php
            $data = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY id_ruang ASC");
            while ($d = mysqli_fetch_assoc($data)) {
            ?>
            <tr>
                <td><?= $d['id_ruang'] ?></td>
                <td><?= $d['nama_ruangan'] ?></td>
                <td><?= $d['tipe'] ?></td>
                <td>
                    <a href="?edit=<?= $d['id_ruang'] ?>">Edit</a>
                    <a href="?hapus=<?= $d['id_ruang'] ?>"
                       onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</main>
</div>

</body>
</html>
