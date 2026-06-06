<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id_user'];
$id_mobil = $_POST['id_mobil'];
$jumlah = $_POST['jumlah'];

mysqli_query(
    $koneksi,
    "CALL sewa_mobil(
        '$id_user',
        '$id_mobil',
        '$jumlah'
    )"
);

echo "
<script>
alert('Mobil berhasil disewa');
window.location='dashboard.php';
</script>
";
?>