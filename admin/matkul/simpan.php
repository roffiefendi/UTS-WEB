<?php
include_once('koneksi.php');

$kode_matkul = $_POST['kode_matkul'];
$nama = $_POST['nama'];
$sks = $_POST['sks'];

$query = "INSERT INTO matkul (kode_matkul, nama, sks) VALUES ('$kode_matkul', '$nama', '$sks')";
if (mysqli_query($mysqli, $query)) {
  echo "<script>alert('✅ Data mata kuliah berhasil disimpan!');window.location='index.php?page=matkul';</script>";
} else {
  echo "<script>alert('❌ Gagal menyimpan data: " . mysqli_error($mysqli) . "');history.back();</script>";
}
?>
