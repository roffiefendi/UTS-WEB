<?php
include_once('koneksi.php');

$kode_matkul = $_POST['kode_matkul'];
$nama = $_POST['nama'];
$sks = $_POST['sks'];

$query = "UPDATE matkul SET nama='$nama', sks='$sks' WHERE kode_matkul='$kode_matkul'";
if (mysqli_query($mysqli, $query)) {
  echo "<script>alert('✅ Data mata kuliah berhasil diperbarui!');window.location='index.php?page=matkul';</script>";
} else {
  echo "<script>alert('❌ Gagal memperbarui data: " . mysqli_error($mysqli) . "');history.back();</script>";
}
?>
