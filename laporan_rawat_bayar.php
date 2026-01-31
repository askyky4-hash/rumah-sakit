<?php
require __DIR__ . "/../databes/koneksi.php";

$sql = "
SELECT
  ri.id_rawat,
  ps.id_pasien,
  ps.nama_pasien,
  rg.nama_ruangan,
  rg.tipe AS tipe_ruangan,
  ri.lama_hari,
  IFNULL(pb.total_bayar, 0) AS total_bayar,
  IFNULL(pb.metode, '-') AS metode
FROM transaksi_rawat_inap ri
JOIN pasien ps ON ri.id_pasien = ps.id_pasien
JOIN ruangan rg ON ri.id_ruang = rg.id_ruang
LEFT JOIN (
  SELECT
    id_pasien,
    SUM(CAST(total AS UNSIGNED)) AS total_bayar,
    GROUP_CONCAT(DISTINCT metode ORDER BY metode SEPARATOR ', ') AS metode
  FROM transaksi_pembayaran
  GROUP BY id_pasien
) pb ON ri.id_pasien = pb.id_pasien
ORDER BY ri.id_rawat
";

$query = mysqli_query($conn, $sql);
if (!$query) {
    die("QUERY ERROR: " . mysqli_error($conn));
}
?>

<div class="table-box">
<table border="1" cellpadding="8" cellspacing="0" width="100%">
<thead>
<tr>
  <th>ID Rawat</th>
  <th>ID Pasien</th>
  <th>Nama Pasien</th>
  <th>Ruangan</th>
  <th>Tipe</th>
  <th>Lama Hari</th>
  <th>Total Bayar</th>
  <th>Metode</th>
</tr>
</thead>
<tbody>

<?php if (mysqli_num_rows($query) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($query)): ?>
    <tr>
      <td><?= htmlspecialchars($row['id_rawat']) ?></td>
      <td><?= htmlspecialchars($row['id_pasien']) ?></td>
      <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
      <td><?= htmlspecialchars($row['nama_ruangan']) ?></td>
      <td><?= htmlspecialchars($row['tipe_ruangan']) ?></td>
      <td><?= htmlspecialchars($row['lama_hari']) ?></td>
      <td><?= htmlspecialchars($row['total_bayar']) ?></td>
      <td><?= htmlspecialchars($row['metode']) ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
      <td colspan="8">Data tidak ditemukan</td>
    </tr>
<?php endif; ?>

</tbody>
</table>
</div>
