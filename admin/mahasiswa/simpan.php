<?php
include_once('koneksi.php');

// Ambil data dari form
$nim     = $_POST['nim'];
$nidn    = $_POST['nidn'];
$nama    = $_POST['nama'];
$gender  = $_POST['gender'];
$no_hp   = $_POST['no_hp'];

// Cek apakah NIM sudah ada di database
$cek = "SELECT COUNT(nim) AS jml FROM mahasiswa WHERE nim='$nim'";
$return = mysqli_query($mysqli, $cek);
$data = mysqli_fetch_assoc($return);
$ada = $data['jml'];

if ($ada > 0) {
    echo "<script>
            alert('❌ NIM sudah digunakan!');
            window.location.href='index.php?page=mahasiswa';
          </script>";
} else {
    // Query untuk menyimpan data
    $sql = "INSERT INTO mahasiswa (nim, nidn, nama, gender, no_hp)
            VALUES ('$nim', '$nidn', '$nama', '$gender', '$no_hp')";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "<script>
                alert('✅ Data mahasiswa berhasil disimpan!');
                window.location.href='index.php?page=mahasiswa';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal menyimpan data: " . mysqli_error($mysqli) . "');
                window.location.href='index.php?page=mahasiswa';
              </script>";
    }
}
?>
