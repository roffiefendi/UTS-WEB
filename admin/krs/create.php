<?php
include_once('koneksi.php');
$mahasiswa = mysqli_query($mysqli, "SELECT * FROM mahasiswa ORDER BY nama ASC");
$matkul = mysqli_query($mysqli, "SELECT * FROM matkul ORDER BY nama ASC");
?>

<!-- Library CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container-fluid mt-4">
  <div class="card card-info card-outline shadow">
    <div class="card-header bg-info text-white">
      <h5><i class="fas fa-plus-circle"></i> Tambah KRS</h5>
    </div>

    <form action="krs/simpan.php" method="POST" class="needs-validation" novalidate>
      <div class="card-body">
        <div class="row g-3">
          <!-- Pilihan Mahasiswa -->
          <div class="col-md-4">
            <label class="form-label fw-bold">Mahasiswa</label>
            <select name="nim" class="form-select" required>
              <option value="">-- Pilih Mahasiswa --</option>
              <?php while ($mhs = mysqli_fetch_assoc($mahasiswa)) { ?>
                <option value="<?= $mhs['nim']; ?>">
                  <?= $mhs['nim'] . ' - ' . $mhs['nama']; ?>
                </option>
              <?php } ?>
            </select>
            <div class="invalid-feedback">Silakan pilih mahasiswa.</div>
          </div>

          <!-- Input Semester -->
          <div class="col-md-4">
            <label class="form-label fw-bold">Semester</label>
            <input type="number" name="semester" class="form-control" min="1" max="14" required>
            <div class="invalid-feedback">Masukkan semester yang valid.</div>
          </div>
        </div>

        <!-- Pilihan Mata Kuliah dengan Checkbox -->
        <div class="mt-4">
          <label class="form-label fw-bold">Pilih Mata Kuliah</label>
          <div class="row">
            <?php while ($mk = mysqli_fetch_assoc($matkul)) { ?>
              <div class="col-md-4">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="kode_matkul[]" value="<?= $mk['kode_matkul']; ?>" id="mk_<?= $mk['kode_matkul']; ?>">
                  <label class="form-check-label" for="mk_<?= $mk['kode_matkul']; ?>">
                    <?= $mk['kode_matkul'] . ' - ' . $mk['nama']; ?>
                  </label>
                </div>
              </div>
            <?php } ?>
          </div>
          <div class="form-text text-muted">Pilih satu atau lebih mata kuliah dengan mencentang kotak di atas.</div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button type="reset" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</button>
        <button type="submit" class="btn btn-info">
          <i class="fas fa-save"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
