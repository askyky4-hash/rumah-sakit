<?php
include "../databes/koneksi.php";

/* ================= TAMBAH ================= */
if (isset($_POST['tambah'])) {
    $id    = $_POST['id_obat'];
    $nama  = $_POST['nama_obat'];
    $jenis = $_POST['jenis'];
    mysqli_query($conn, "INSERT INTO obat (id_obat , nama_obat, jenis) VALUES ('$id','$nama','$jenis')");
    header("Location: obat.php");
    exit;
}

/* ================= HAPUS ================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM obat WHERE id_obat='$id'");
    header("Location: obat.php");
    exit;
}

/* ================= EDIT ================= */
$edit = false;
$dataEdit = [];

if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $q = mysqli_query($conn, "SELECT * FROM obat WHERE id_obat='$id'");
    $dataEdit = mysqli_fetch_assoc($q);
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {
    $id    = $_POST['id_obat'];
    $nama  = $_POST['nama_obat'];
    $jenis = $_POST['jenis'];
    mysqli_query($conn, "UPDATE obat SET nama_obat='$nama', jenis='$jenis' WHERE id_obat='$id'");
    header("Location: obat.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Obat</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{
    font-family:Segoe UI, sans-serif;
    background:#ffd9e6;
}
.layout{
    display:flex;
    min-height:100vh;
}
.sidebar{
    width:240px;
    background:#f8c2d1;
    padding:20px;
}
.sidebar h2{
    margin-bottom:25px;
}
.sidebar a{
    display:block;
    text-decoration:none;
    color:#5a2b5a;
    padding:10px;
    border-radius:6px;
    margin-bottom:6px;
}
.sidebar a.active,
.sidebar a:hover{
    background:#f7a8c3;
    font-weight:bold;
}

.main{
    flex:1;
    padding:30px;
}
.card{
    background:#fce4ec;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}
input, select{
    padding:8px;
    margin-right:10px;
    border-radius:5px;
    border:1px solid #ccc;
}
button{
    padding:8px 15px;
    background:#8b2d8b;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th,td{
    padding:10px;
    border-bottom:1px solid #e0b0e0;
}
th{
    background:#f4c7db;
}
.action a{
    margin-right:10px;
    color:#8b2d8b;
    text-decoration:none;
    font-weight:bold;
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
<div class="main">

<div class="card">
    <h2><?= $edit ? "Edit Obat" : "Tambah Obat" ?></h2>
    <form method="post">
        <input type="hidden" name="id_obat" value="<?= $edit ? $dataEdit['id_obat'] : '' ?>">
        <input type="text" name="id_obat" placeholder="ID Obat"
               value="<?= $edit ? $dataEdit['id_obat'] : '' ?>" required>

        <input type="text" name="nama_obat" placeholder="Nama Obat"
               value="<?= $edit ? $dataEdit['nama_obat'] : '' ?>" required>

        <select name="jenis" required>
            <option value="">Jenis</option>
            <?php
            $jenis = ["Tablet","Kapsul","Sirup","Cair","Serbuk"];
            foreach($jenis as $j){
                $sel = ($edit && $dataEdit['jenis']==$j) ? "selected" : "";
                echo "<option $sel>$j</option>";
            }
            ?>
        </select>

        <?php if($edit){ ?>
            <button name="update">Update</button>
            <a href="obat.php">Batal</a>
        <?php }else{ ?>
            <button name="tambah">Tambah</button>
        <?php } ?>
    </form>
</div>

<div class="card">
    <h2>Data Obat</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Obat</th>
            <th>Jenis</th>
            <th>Aksi</th>
        </tr>

        <?php
        $q = mysqli_query($conn,"SELECT * FROM obat ORDER BY id_obat ASC");
        while($d = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?= $d['id_obat'] ?></td>
            <td><?= $d['nama_obat'] ?></td>
            <td><?= $d['jenis'] ?></td>
            <td class="action">
                <a href="?edit=<?= $d['id_obat'] ?>">Edit</a>
                <a href="?hapus=<?= $d['id_obat'] ?>"
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</div>
</div>

</body>
</html>
