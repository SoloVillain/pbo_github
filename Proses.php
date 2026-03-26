<?php
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$alamat = $_POST['alamat'];

header("Location: hasil.php?nama=$nama&umur=$umur&alamat=$alamat");
?>