<?php
include_once('../koneksi.php');

$nim = $_POST['nim'];
$semester = $_POST['semester'];
$kode_matkul = $_POST['kode_matkul'];
$tanggal = date('Y-m-d'); // otomatis ambil tanggal hari ini

// --- Cek apakah mahasiswa sudah punya KRS di semester ini ---
$cek = mysqli_query($mysqli, "SELECT * FROM krs WHERE nim='$nim' AND semester='$semester'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Mahasiswa sudah memiliki KRS untuk semester ini!');
        window.location='../index.php?page=krs';
    </script>";
    exit;
}

// --- Simpan ke tabel krs (header) ---
mysqli_query($mysqli, "INSERT INTO krs (nim, semester, tanggal) VALUES ('$nim', '$semester', '$tanggal')");
$kode_krs = mysqli_insert_id($mysqli); // ambil kode_krs yang baru saja disimpan

// --- Simpan ke tabel krs_detail (bisa banyak matkul) ---
foreach ($kode_matkul as $km) {
    mysqli_query($mysqli, "INSERT INTO krs_detail (kode_krs, kode_matkul) VALUES ('$kode_krs', '$km')");
}

echo "<script>
    alert('Data KRS berhasil disimpan!');
    window.location='../index.php?page=krs';
</script>";
?>
