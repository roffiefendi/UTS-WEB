<?php
include_once('koneksi.php');

// Ambil data dari form
$nidn   = mysqli_real_escape_string($mysqli, $_POST['nidn']);
$nama   = mysqli_real_escape_string($mysqli, $_POST['nama']);
$gender = mysqli_real_escape_string($mysqli, $_POST['gender']);
$no_hp  = mysqli_real_escape_string($mysqli, $_POST['no_hp']);

// Cek apakah NIDN sudah ada
$cek = "SELECT COUNT(*) AS jml FROM dosen WHERE nidn = '$nidn'";
$result = mysqli_query($mysqli, $cek);
$data = mysqli_fetch_assoc($result);

if ($data['jml'] > 0) {
    echo "<script>
            alert('❌ NIDN sudah digunakan!');
            window.location.href='index.php?page=dosen_input';
          </script>";
    exit;
}

// Simpan ke database
$sql = "INSERT INTO dosen (nidn, nama, gender, no_hp)
        VALUES ('$nidn', '$nama', '$gender', '$no_hp')";

if (mysqli_query($mysqli, $sql)) {
    echo "<script>
            alert('✅ Data dosen berhasil disimpan!');
            window.location.href='index.php?page=dosen';
          </script>";
} else {
    echo "<script>
            alert('⚠️ Terjadi kesalahan saat menyimpan data!');
            window.history.back();
          </script>";
}
?>
