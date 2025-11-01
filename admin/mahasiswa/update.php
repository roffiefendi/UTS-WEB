<?php
include_once('koneksi.php');

// Pastikan semua field dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = mysqli_real_escape_string($mysqli, $_POST['nim']);
    $nama    = mysqli_real_escape_string($mysqli, $_POST['nama']);
    $gender  = mysqli_real_escape_string($mysqli, $_POST['gender']);
    $no_hp   = mysqli_real_escape_string($mysqli, $_POST['no_hp']);
    $nidn    = isset($_POST['nidn']) ? mysqli_real_escape_string($mysqli, $_POST['nidn']) : null;

    // Cek apakah dosen pembimbing masih ada di tabel dosen
    if ($nidn) {
        $cek_dosen = mysqli_query($mysqli, "SELECT * FROM dosen WHERE nidn='$nidn'");
        if (mysqli_num_rows($cek_dosen) == 0) {
            echo "<script>
                    alert('❌ Dosen pembimbing dengan NIDN $nidn tidak ditemukan!');
                    window.history.back();
                  </script>";
            exit;
        }
    }

    // Query update data mahasiswa
    $query = "UPDATE mahasiswa 
              SET nama='$nama', gender='$gender', no_hp='$no_hp'";

    // Tambahkan pembaruan dosen pembimbing jika ada
    if ($nidn) {
        $query .= ", nidn='$nidn'";
    }

    $query .= " WHERE nim='$nim'";

    if (mysqli_query($mysqli, $query)) {
        echo "<script>
                alert('✅ Data mahasiswa berhasil diperbarui!');
                window.location.href='index.php?page=mahasiswa';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal memperbarui data: " . mysqli_error($mysqli) . "');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('Akses tidak valid!');
            window.location.href='index.php?page=mahasiswa';
          </script>";
}
?>
