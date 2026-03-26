<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input</title>
</head>
<body>

<h2>Hasil Input Data</h2>

<?php
include 'Data.php';

// ambil data dari URL
$nama = $_GET['nama'];
$umur = $_GET['umur'];
$alamat = $_GET['alamat'];

// buat object
$data = new Data($nama, $umur, $alamat);

echo $data->tampilkan();
?>

<br><br>
<a href="index.php">Kembali ke Form</a>

</body>
</html>