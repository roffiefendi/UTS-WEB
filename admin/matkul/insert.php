<div class="container-fluid mt-4">
    <div class="card card-info card-outline shadow">
        <div class="card-header bg-info text-white">
      <h5 class="mb-0"><i class="fas fa-book"></i> Tambah Data Mata Kuliah</h5>
    </div>

    <form action="index.php?page=matkul_tangkap" method="POST" class="needs-validation" novalidate>
      <div class="card-body">
        <div class="row g-3">

          <!-- Kode Matkul -->
          <div class="col-md-6">
            <label class="form-label fw-bold">Kode Mata Kuliah</label>
            <input type="text" name="kode_matkul" class="form-control" placeholder="Masukkan kode mata kuliah" required>
            <div class="invalid-feedback">Kode mata kuliah wajib diisi.</div>
          </div>

          <!-- Nama Matkul -->
          <div class="col-md-6">
            <label class="form-label fw-bold">Nama Mata Kuliah</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama mata kuliah" required>
            <div class="invalid-feedback">Nama mata kuliah wajib diisi.</div>
          </div>

          <!-- SKS -->
          <div class="col-md-6">
            <label class="form-label fw-bold">Jumlah SKS</label>
            <input type="number" name="sks" class="form-control" placeholder="Masukkan jumlah SKS" min="1" required>
            <div class="invalid-feedback">Jumlah SKS wajib diisi (minimal 1).</div>
          </div>

        </div>
      </div>

      <div class="card-footer text-end">
        <button type="reset" class="btn btn-secondary">
          <i class="fas fa-undo"></i> Reset
        </button>
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-save"></i> Simpan
                </button>
      </div>
    </form>
  </div>
</div>

<!-- Validasi Bootstrap -->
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
