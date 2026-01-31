<?php
include "../databes/koneksi.php";

/* ================= TAMBAH DATA ================= */
if (isset($_POST['tambah'])) {
    $id     = $_POST['id_dokter'];
    $nama      = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialis'];

    mysqli_query($conn, "INSERT INTO dokter (id_dokter, nama_dokter, spesialis)
                         VALUES ('$id','$nama','$spesialis')");
    header("Location: dokter.php");
    exit;
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM dokter WHERE id_dokter='$id'");
    header("Location: dokter.php");
    exit;
}

/* ================= AMBIL DATA EDIT ================= */
$edit = false;
$dataEdit = [];

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = true;
    $q = mysqli_query($conn, "SELECT * FROM dokter WHERE id_dokter='$id'");
    $dataEdit = mysqli_fetch_assoc($q);
}

/* ================= UPDATE DATA ================= */
if (isset($_POST['update'])) {
    $id        = $_POST['id_dokter'];
    $nama      = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialis'];

    mysqli_query($conn, "UPDATE dokter SET
        nama_dokter='$nama',
        spesialis='$spesialis'
        WHERE id_dokter='$id'");

    header("Location: dokter.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dokter</title>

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
        <h2><?= $edit ? "✏️ Edit Dokter" : "➕ Tambah Dokter"; ?></h2>

        <form method="post">
            <input type="hidden" name="id_dokter"
                   value="<?= $edit ? $dataEdit['id_dokter'] : '' ?>">

            <input type="text" name="id_dokter" placeholder="Id Dokter"
                   value="<?= $edit ? $dataEdit['id_dokter'] : '' ?>" required>

            <input type="text" name="nama_dokter" placeholder="Nama Dokter"
                   value="<?= $edit ? $dataEdit['nama_dokter'] : '' ?>" required>

            <input type="text" name="spesialis" placeholder="Spesialis"
                   value="<?= $edit ? $dataEdit['spesialis'] : '' ?>" required>

            <?php if ($edit) { ?>
                <button type="submit" name="update">Update</button>
                <a href="dokter.php">Batal</a>
            <?php } else { ?>
                <button type="submit" name="tambah">Tambah</button>
            <?php } ?>
        </form>
    </div>

    <div class="card">
        <h2>📋 Daftar Dokter</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Dokter</th>
                <th>Spesialis</th>
                <th>Aksi</th>
            </tr>

            <?php
            $data = mysqli_query($conn, "SELECT * FROM dokter ORDER BY id_dokter ASC");
            while ($d = mysqli_fetch_assoc($data)) {
            ?>
            <tr>
                <td><?= $d['id_dokter'] ?></td>
                <td><?= $d['nama_dokter'] ?></td>
                <td><?= $d['spesialis'] ?></td>
                <td>
                    <a href="?edit=<?= $d['id_dokter'] ?>">Edit</a>
                    <a href="?hapus=<?= $d['id_dokter'] ?>"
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
