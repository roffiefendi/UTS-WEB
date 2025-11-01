<?php
include_once('koneksi.php');
$kode_matkul = $_GET['kode_matkul'];

if (mysqli_query($mysqli, "DELETE FROM matkul WHERE kode_matkul='$kode_matkul'")) {
  echo "<script>alert('✅ Data mata kuliah berhasil dihapus!');window.location='index.php?page=matkul';</script>";
} else {
  echo "<script>alert('❌ Gagal menghapus data: " . mysqli_error($mysqli) . "');history.back();</script>";
}
?>
