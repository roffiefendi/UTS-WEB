<?php
include_once('koneksi.php');
$kode_matkul = $_GET['kode_matkul'];
$result = mysqli_query($mysqli, "SELECT * FROM matkul WHERE kode_matkul='$kode_matkul'");
$data = mysqli_fetch_assoc($result);
?>

<div class="container-fluid mt-4">
  <div class="card card-warning card-outline shadow">
    <div class="card-header bg-warning text-white">
      <h5><i class="fas fa-edit"></i> Edit Mata Kuliah</h5>
    </div>

    <form action="index.php?page=matkul_update" method="POST">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-bold">Kode Matkul</label>
            <input type="text" name="kode_matkul" class="form-control" value="<?= $data['kode_matkul']; ?>" readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold">Nama Matkul</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold">Jumlah SKS</label>
            <input type="number" name="sks" class="form-control" value="<?= $data['sks']; ?>" min="1" required>
          </div>
        </div>
      </div>
      <div class="card-footer text-end">
        <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
        <a href="index.php?page=matkul" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
