<?php
include_once('koneksi.php');

$nidn   = $_POST['nidn'];
$nama   = $_POST['nama'];
$gender = $_POST['gender'];
$no_hp  = $_POST['no_hp'];

$sql = "UPDATE dosen SET 
        nama='$nama',
        gender='$gender',
        no_hp='$no_hp'
        WHERE nidn='$nidn'";

if (mysqli_query($mysqli, $sql)) {
    echo "<script>
            alert('✅ Data berhasil diperbarui!');
            window.location.href='index.php?page=dosen';
          </script>";
} else {
    echo "<script>
            alert('❌ Gagal memperbarui data!');
            window.history.back();
          </script>";
}
?>
