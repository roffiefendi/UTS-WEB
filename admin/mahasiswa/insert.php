<div class="container-fluid mt-4">
    <div class="card card-info card-outline shadow">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-user-plus"></i> Tambah Data Mahasiswa</h5>
        </div>

        <form action="index.php?page=mahasiswa_tangkap" method="POST" class="needs-validation" novalidate>
            <div class="card-body">
                <div class="row g-3">
                    <!-- NIM -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                        <div class="invalid-feedback">NIM wajib diisi.</div>
                    </div>

                    <!-- Nama -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama mahasiswa" required>
                        <div class="invalid-feedback">Nama wajib diisi.</div>
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="" disabled selected>Pilih gender...</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <div class="invalid-feedback">Silakan pilih gender.</div>
                    </div>

                    <!-- No HP -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="Masukkan nomor HP" required>
                        <div class="invalid-feedback">Nomor HP wajib diisi.</div>
                    </div>

                    <!-- Dosen Pembimbing (NIDN) -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Dosen Pembimbing (NIDN)</label>
                        <select name="nidn" class="form-select" required>
                            <option value="" disabled selected>Pilih dosen pembimbing...</option>
                            <?php
                            include_once('koneksi.php');
                            $q = mysqli_query($mysqli, "SELECT nidn, nama FROM dosen ORDER BY nama ASC");
                            while ($d = mysqli_fetch_array($q)) {
                                echo "<option value='{$d['nidn']}'>{$d['nama']} ({$d['nidn']})</option>";
                            }
                            ?>
                        </select>
                        <div class="invalid-feedback">Silakan pilih dosen pembimbing.</div>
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
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
</script>
