<?php
include "../databes/koneksi.php";

/* ================= TAMBAH DATA ================= */
if (isset($_POST['tambah'])) {
    $id   = $_POST['id_asuransi'];
    $nama = $_POST['nama_asuransi'];
    $tipe = $_POST['tipe'];

    mysqli_query($conn, "
        INSERT INTO asuransi (id_asuransi, nama_asuransi, tipe)
        VALUES ('$id','$nama','$tipe')
    ");

    header("Location: asuransi.php");
    exit;
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM asuransi WHERE id_asuransi='$id'");
    header("Location: asuransi.php");
    exit;
}

/* ================= EDIT ================= */
$edit = false;
$dataEdit = [];

if (isset($_GET['edit'])) {
    $edit = true;
    $q = mysqli_query($conn, "SELECT * FROM asuransi WHERE id_asuransi='$_GET[edit]'");
    $dataEdit = mysqli_fetch_assoc($q);
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {
    mysqli_query($conn, "
        UPDATE asuransi SET
            nama_asuransi='$_POST[nama_asuransi]',
            tipe='$_POST[tipe]'
        WHERE id_asuransi='$_POST[id_asuransi]'
    ");

    header("Location: asuransi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Asuransi</title>

    <!-- CSS DISAMAKAN DENGAN DOKTER -->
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
        input, select, button {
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
    <h2>📊 CRUD System</h2>
    <ul>
        <li><a href="../index/dashboard.php">🏠 Dashboard</a></li>
        <li><a class="active" href="asuransi.php">🏥 Data Asuransi</a></li>
        <li><a href="dokter.php">👨‍⚕️ Data Dokter</a></li>
    </ul>
</aside>

<!-- MAIN -->
<main class="main">

<div class="card">
    <h2><?= $edit ? "✏️ Edit Asuransi" : "➕ Tambah Asuransi"; ?></h2>

    <form method="post">
        <input type="text" name="id_asuransi" placeholder="ID Asuransi"
               value="<?= $edit ? $dataEdit['id_asuransi'] : '' ?>"
               <?= $edit ? 'readonly' : '' ?> required>

        <input type="text" name="nama_asuransi" placeholder="Nama Asuransi"
               value="<?= $edit ? $dataEdit['nama_asuransi'] : '' ?>" required>

        <select name="tipe" required>
            <option value="">Pilih Tipe</option>
            <option value="Pemerintah" <?= ($edit && $dataEdit['tipe']=='Pemerintah')?'selected':'' ?>>Pemerintah</option>
            <option value="Swasta" <?= ($edit && $dataEdit['tipe']=='Swasta')?'selected':'' ?>>Swasta</option>
        </select>

        <?php if ($edit): ?>
            <button name="update">Update</button>
            <a href="asuransi.php">Batal</a>
        <?php else: ?>
            <button name="tambah">Tambah</button>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h2>📋 Daftar Asuransi</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Asuransi</th>
            <th>Tipe</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($conn, "SELECT * FROM asuransi ORDER BY id_asuransi");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $d['id_asuransi'] ?></td>
            <td><?= $d['nama_asuransi'] ?></td>
            <td><?= $d['tipe'] ?></td>
            <td>
                <a href="?edit=<?= $d['id_asuransi'] ?>">Edit</a>
                <a href="?hapus=<?= $d['id_asuransi'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</main>
</div>

</body>
</html>
