<?php
include_once('koneksi.php');
$nim = $_GET['nim'];

// Ambil data mahasiswa yang akan diedit
$query = "SELECT * FROM mahasiswa WHERE nim='$nim'";
$result = mysqli_query($mysqli, $query);
$data = mysqli_fetch_assoc($result);

// Ambil semua dosen untuk dropdown
$dosen_query = "SELECT nidn, nama FROM dosen ORDER BY nama ASC";
$dosen_result = mysqli_query($mysqli, $dosen_query);
?>

<div class="container-fluid mt-4">
    <div class="card card-warning card-outline shadow">
        <div class="card-header bg-warning text-white">
            <h5><i class="fas fa-user-edit"></i> Edit Data Mahasiswa</h5>
        </div>

        <form action="index.php?page=mahasiswa_update" method="POST" class="needs-validation" novalidate>
            <div class="card-body">
                <div class="row g-3">
                    <!-- NIM -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?= $data['nim']; ?>" readonly>
                    </div>

                    <!-- Nama -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="L" <?= $data['gender'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?= $data['gender'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>

                    <!-- Dosen Pembimbing -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Dosen Pembimbing (NIDN)</label>
                        <select name="nidn" class="form-select" required>
                            <option value="" disabled <?= empty($data['nidn']) ? 'selected' : ''; ?>>Pilih dosen...</option>
                            <?php while ($dosen = mysqli_fetch_assoc($dosen_result)) : ?>
                                <option value="<?= $dosen['nidn']; ?>" <?= $dosen['nidn'] == $data['nidn'] ? 'selected' : ''; ?>>
                                    <?= $dosen['nama']; ?> (<?= $dosen['nidn']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="invalid-feedback">Silakan pilih dosen pembimbing.</div>
                    </div>

                    <!-- No HP -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp']; ?>" required>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="index.php?page=mahasiswa" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Validasi Bootstrap -->
<script>
(() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
