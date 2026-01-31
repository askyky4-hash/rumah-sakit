<?php
include "../databes/koneksi.php";

/* TAMBAH */
if (isset($_POST['tambah'])) {

    $id_rawat   = $_POST['id_rawat'];
    $tgl_rawat  = $_POST['tgl_rawat'];
    $id_pasien  = $_POST['id_pasien'];
    $id_dokter  = $_POST['id_dokter'];
    $id_asuransi= $_POST['id_asuransi'];

    $sql = "INSERT INTO rawat_inap (id_rawat, tgl_rawat, id_pasien, id_dokter, id_asuransi)
            VALUES ('$id_rawat','$tgl_rawat','$id_pasien','$id_dokter','$id_asuransi')";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("ERROR INSERT: " . mysqli_error($conn));
    }

    header("Location: rawat_inap.php");
    exit;
}

/* HAPUS */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM rawat_inap WHERE id_rawat='$_GET[hapus]'");
    header("Location: rawat_inap.php");

}

/* EDIT */
$edit = false;
$data = [];
if (isset($_GET['edit'])) {
    $edit = true;
    $q = mysqli_query($conn, "SELECT * FROM rawat_inap WHERE id_rawat='$_GET[edit]'");
    $data = mysqli_fetch_assoc($q);
}

/* UPDATE */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE rawat_inap SET
        tgl_rawat='$_POST[tgl_rawat]',
        id_pasien='$_POST[id_pasien]',
        id_dokter='$_POST[id_dokter]',
        id_asuransi='$_POST[id_asuransi]'
        WHERE id_rawat='$_POST[id_rawat]'
    ");
    header("Location: rawat_inap.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rawat Inap</title>
<style>
body{font-family:Arial;background:#ffd9e6;margin:0}
.layout{display:flex}
aside{width:220px;background:#f8c2d1;padding:20px}
main{flex:1;padding:30px}
.card{background:#fce4ec;padding:20px;border-radius:10px;margin-bottom:20px}
input,button{padding:8px;margin:5px}
button{background:#8b2d8b;color:#fff;border:none}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ccc}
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
<aside>
<h3>🏥 Rumah Sakit</h3>
<a href="rawat_inap.php">Rawat Inap</a>
</aside>

<main>

<div class="card">
<form method="post">
<input type="number" name="id_rawat" placeholder="ID Rawat"
value="<?= $edit?$data['id_rawat']:'' ?>" <?= $edit?'readonly':'' ?> required>
<input type="date" name="tgl_rawat" value="<?= $edit?$data['tgl_rawat']:'' ?>" required>
<input type="number" name="id_pasien" placeholder="ID Pasien" value="<?= $edit?$data['id_pasien']:'' ?>" required>
<input type="number" name="id_dokter" placeholder="ID Dokter" value="<?= $edit?$data['id_dokter']:'' ?>" required>
<input type="number" name="id_asuransi" placeholder="ID Asuransi" value="<?= $edit?$data['id_asuransi']:'' ?>" required>
<button type="submit" name="<?= $edit?'update':'tambah' ?>">
<?= $edit?'Update':'Tambah' ?>
</button>
</form>
</div>

<div class="card">
<table>
<tr>
<th>ID</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Asuransi</th><th>Aksi</th>
</tr>
<?php
$q = mysqli_query($conn,"SELECT * FROM rawat_inap");
while($r=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $r['id_rawat'] ?></td>
<td><?= $r['tgl_rawat'] ?></td>
<td><?= $r['id_pasien'] ?></td>
<td><?= $r['id_dokter'] ?></td>
<td><?= $r['id_asuransi'] ?></td>
<td>
<a href="?edit=<?= $r['id_rawat'] ?>">Edit</a> |
<a href="?hapus=<?= $r['id_rawat'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>

</main>
</div>
</body>
</html>
