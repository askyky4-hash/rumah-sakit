<?php
include "../databes/koneksi.php";

/* ================= TAMBAH DATA ================= */
if (isset($_POST['tambah'])) {
    $id_periksa = $_POST['id_periksa'];
    $id_pasien  = $_POST['id_pasien'];
    $id_dokter  = $_POST['id_dokter'];
    $id_poli    = $_POST['id_poli'];
    $tanggal    = $_POST['tanggal_periksa'];
    $keluhan    = $_POST['keluhan'];
    $diagnosa   = $_POST['diagnosa'];

    mysqli_query($conn, "INSERT INTO transaksi_periksa 
        VALUES (
            '$id_periksa',
            '$id_pasien',
            '$id_dokter',
            '$id_poli',
            '$tanggal',
            '$keluhan',
            '$diagnosa'
        )");

    header("Location: transaksi_periksa.php");
    exit;
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi_periksa WHERE id_periksa='$id'");
    header("Location: transaksi_periksa.php");
    exit;
}

/* ================= EDIT ================= */
$edit = false;
$dataEdit = [];

if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $q = mysqli_query($conn, "SELECT * FROM transaksi_periksa WHERE id_periksa='$id'");
    $dataEdit = mysqli_fetch_assoc($q);
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE transaksi_periksa SET
        id_pasien='$_POST[id_pasien]',
        id_dokter='$_POST[id_dokter]',
        id_poli='$_POST[id_poli]',
        tanggal_periksa='$_POST[tanggal_periksa]',
        keluhan='$_POST[keluhan]',
        diagnosa='$_POST[diagnosa]'
        WHERE id_periksa='$_POST[id_periksa]'
    ");

    header("Location: transaksi_periksa.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Periksa</title>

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
.sidebar {
    width: 230px;
    background: #f8c2d1;
    padding: 20px;
}
.sidebar h2 {
    margin-bottom: 20px;
}
.sidebar a {
    display: block;
    margin: 10px 0;
    color: #5a2b5a;
    font-weight: bold;
    text-decoration: none;
}
.main {
    flex: 1;
    padding: 30px;
}
.card {
    background: #fce4ec;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 0 10px rgba(0,0,0,.1);
}
input, textarea, button {
    padding: 8px;
    margin: 5px;
    border-radius: 6px;
    border: 1px solid #cc99bb;
}
textarea {
    width: 98%;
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
}
</style>
</head>

<body>
<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>📊 CRUD RS</h2>
    <a href="../index/dashboard.php">Dashboard</a>
    <a href="transaksi_pendaftaran.php">Pendaftaran</a>
    <a href="transaksi_periksa.php">Periksa</a>
    <a href="transaksi_pembayaran.php">Pembayaran</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="card">
<h2><?= $edit ? "✏️ Edit Periksa" : "➕ Tambah Periksa"; ?></h2>

<form method="post">
    <input type="text" name="id_periksa" placeholder="ID Periksa (PK001)"
        value="<?= $edit ? $dataEdit['id_periksa'] : '' ?>"
        <?= $edit ? 'readonly' : '' ?> required>

    <input type="text" name="id_pasien" placeholder="ID Pasien"
        value="<?= $edit ? $dataEdit['id_pasien'] : '' ?>" required>

    <input type="text" name="id_dokter" placeholder="ID Dokter"
        value="<?= $edit ? $dataEdit['id_dokter'] : '' ?>" required>

    <input type="text" name="id_poli" placeholder="ID Poli"
        value="<?= $edit ? $dataEdit['id_poli'] : '' ?>" required>

    <input type="date" name="tanggal_periksa"
        value="<?= $edit ? $dataEdit['tanggal_periksa'] : '' ?>" required>

    <textarea name="keluhan" placeholder="Keluhan" required><?= $edit ? $dataEdit['keluhan'] : '' ?></textarea>

    <textarea name="diagnosa" placeholder="Diagnosa" required><?= $edit ? $dataEdit['diagnosa'] : '' ?></textarea>

    <?php if ($edit): ?>
        <button name="update">Update</button>
        <a href="transaksi_periksa.php">Batal</a>
    <?php else: ?>
        <button name="tambah">Tambah</button>
    <?php endif; ?>
</form>
</div>

<div class="card">
<h2>📋 Data Periksa</h2>

<table>
<tr>
    <th>ID</th>
    <th>Pasien</th>
    <th>Dokter</th>
    <th>Poli</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM transaksi_periksa ORDER BY id_periksa ASC");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $d['id_periksa'] ?></td>
    <td><?= $d['id_pasien'] ?></td>
    <td><?= $d['id_dokter'] ?></td>
    <td><?= $d['id_poli'] ?></td>
    <td><?= $d['tanggal_periksa'] ?></td>
    <td>
        <a href="?edit=<?= $d['id_periksa'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_periksa'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
</div>

</div>
</div>
</body>
</html>
