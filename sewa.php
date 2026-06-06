<?php
session_start();
include "koneksi.php";

$id_mobil = $_GET['id'];

$mobil = mysqli_query($koneksi,"
SELECT * FROM mobil
WHERE id_mobil='$id_mobil'
");

$data = mysqli_fetch_assoc($mobil);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sewa Mobil</title>
</head>
<body>

<h2>Sewa Mobil</h2>

<form action="proses_sewa.php" method="POST">

<input type="hidden"
name="id_mobil"
value="<?= $data['id_mobil']; ?>">

<p>
Nama Mobil :
<b><?= $data['nama_mobil']; ?></b>
</p>

<p>
Jumlah Tersedia :
<?= $data['jumlah']; ?>
</p>

<p>
Jumlah Sewa :
<input
type="number"
name="jumlah"
min="1"
max="<?= $data['jumlah']; ?>"
required>
</p>

<button type="submit">
Sewa Sekarang
</button>

</form>

</body>
</html>