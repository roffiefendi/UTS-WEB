<?php
include_once('../koneksi.php');

$kode = $_POST['kode'];
$kode_matkul = $_POST['kode_matkul'];

// Hapus data lama di detail
mysqli_query($mysqli, "DELETE FROM krs_detail WHERE kode_krs='$kode'");

// Simpan ulang matkul baru
$success = true;
foreach ($kode_matkul as $mk) {
  $insert = mysqli_query($mysqli, "INSERT INTO krs_detail (kode_krs, kode_matkul) VALUES ('$kode', '$mk')");
  if (!$insert) {
    $success = false;
    break;
  }
}

if ($success) {
    echo "<script>
            alert('✅ Data berhasil diperbarui!');
            window.location.href='../index.php?page=krs';
          </script>";
} else {
    echo "<script>
            alert('❌ Gagal memperbarui data!');
            window.history.back();
          </script>";
}
?>
