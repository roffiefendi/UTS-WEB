<?php
include_once('../koneksi.php');
$kode = $_GET['kode'];

// Hapus relasi di detail dulu
mysqli_query($mysqli, "DELETE FROM krs_detail WHERE kode_krs='$kode'");
// Hapus data KRS utama
mysqli_query($mysqli, "DELETE FROM krs WHERE kode='$kode'");
    echo "<script>
            alert('Data berhasil dihapus!');
            window.location.href='../index.php?page=krs';
          </script>";
?>
