<?php
include_once('koneksi.php');
$nidn = $_GET['nidn'];

$sql = "DELETE FROM dosen WHERE nidn='$nidn'";

if (mysqli_query($mysqli, $sql)) {
    echo "<script>
            alert('🗑️ Data berhasil dihapus!');
            window.location.href='index.php?page=dosen';
          </script>";
} else {
    echo "<script>
            alert('❌ Gagal menghapus data!');
            window.history.back();
          </script>";
}
?>
