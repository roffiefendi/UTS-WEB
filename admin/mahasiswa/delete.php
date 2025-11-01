<?php
include_once('koneksi.php');

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    // Cek apakah data dengan NIM tersebut ada di database
    $cek = "SELECT COUNT(*) as jml FROM mahasiswa WHERE nim='$nim'";
    $result = mysqli_query($mysqli, $cek);
    $data = mysqli_fetch_assoc($result);

    if ($data['jml'] > 0) {
        // Hapus data mahasiswa
        $sql = "DELETE FROM mahasiswa WHERE nim='$nim'";
        if (mysqli_query($mysqli, $sql)) {
            echo "<script>
                    alert('Data mahasiswa dengan NIM $nim berhasil dihapus');
                    window.location.href='index.php?page=mahasiswa';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data mahasiswa');
                    window.location.href='index.php?page=mahasiswa';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Data mahasiswa tidak ditemukan');
                window.location.href='index.php?page=mahasiswa';
              </script>";
    }
} else {
    echo "<script>
            alert('Parameter NIM tidak ditemukan');
            window.location.href='index.php?page=mahasiswa';
          </script>";
}
?>
