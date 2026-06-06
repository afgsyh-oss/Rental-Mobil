<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id_user'];

$query = mysqli_query($koneksi,"
SELECT
p.*,
m.nama_mobil,
m.harga_sewa
FROM penyewaan p
JOIN mobil m
ON p.id_mobil = m.id_mobil
WHERE p.id_user='$id_user'
ORDER BY p.id_sewa DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Sewa</title>
</head>
<body>

<h2>Riwayat Penyewaan</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Mobil</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

<?php while($d=mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?= $d['id_sewa']; ?></td>

<td><?= $d['nama_mobil']; ?></td>

<td><?= $d['jumlah_sewa']; ?></td>

<td><?= $d['tanggal_sewa']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>