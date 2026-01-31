<?php
include __DIR__ . "/../databes/koneksi.php";

$query = mysqli_query($conn, "
    SELECT
        tp.id_periksa,
        ps.nama_pasien,
        d.nama_dokter
    FROM transaksi_periksa tp
    JOIN transaksi_pendaftaran td ON tp.id_daftar = td.id_daftar
    JOIN pasien ps ON td.id_pasien = ps.id_pasien
    JOIN dokter d ON tp.id_dokter = d.id_dokter
");

if (!$query) {
    die('QUERY ERROR: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Pemeriksaan Pasien</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #ffe6ee;
            margin: 0;
            padding: 20px;
        }

        h3 {
            color: #7a1f4c;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .laporan-box {
            background: #fff0f6;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            max-width: 900px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #f8b6cc;
            color: #5a1030;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #f3c5d6;
        }

        tr:nth-child(even) {
            background: #fff5f9;
        }

        tr:hover {
            background: #fde0eb;
            transition: 0.3s;
        }
    </style>
</head>
<body>

<h3>Laporan Transaksi Pemeriksaan Pasien</h3>

<div class="laporan-box">
    <table>
        <tr>
            <th>No</th>
            <th>ID Periksa</th>
            <th>Nama Pasien</th>
            <th>Nama Dokter</th>
        </tr>

        <?php $no = 1; while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $data['id_periksa'] ?></td>
            <td><?= $data['nama_pasien'] ?></td>
            <td><?= $data['nama_dokter'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
