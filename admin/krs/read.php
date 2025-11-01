<?php
include_once('koneksi.php');
$query = "
  SELECT krs.kode, mahasiswa.nama AS nama_mhs,
         GROUP_CONCAT(matkul.nama SEPARATOR ', ') AS daftar_matkul,
         SUM(matkul.sks) AS total_sks
  FROM krs
  JOIN mahasiswa ON krs.nim = mahasiswa.nim
  JOIN krs_detail ON krs.kode = krs_detail.kode_krs
  JOIN matkul ON krs_detail.kode_matkul = matkul.kode_matkul
  GROUP BY krs.kode, mahasiswa.nama
  ORDER BY krs.kode ASC
";
$result = mysqli_query($mysqli, $query);
?>
<div class="container-fluid">
    <!--begin::Row-->
    <div class="row g-4">
        <div class="col-12">
            <div class="card card-info card-outline mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="fas fa-list"></i> Data KRS</h5>
      <a href="index.php?page=krs_create" class="btn btn-info btn-sm">+ Tambah KRS
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-info text-center">
            <tr>
              <th>Kode</th>
              <th>Mahasiswa</th>
              <th>Mata Kuliah Diambil</th>
              <th>Total SKS</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0) {
              while ($data = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td class="text-center"><?= $data['kode']; ?></td>
                  <td><?= $data['nama_mhs']; ?></td>
                  <td><?= $data['daftar_matkul']; ?></td>
                  <td class="text-center"><?= $data['total_sks']; ?></td>
                  <td class="text-center">
                    <a href="index.php?page=krs_edit&kode=<?= $data['kode']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="krs/delete.php?kode=<?= $data['kode']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                  </td>
                </tr>
            <?php }
            } else {
              echo "<tr><td colspan='5' class='text-center'>Belum ada data KRS.</td></tr>";
            } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
