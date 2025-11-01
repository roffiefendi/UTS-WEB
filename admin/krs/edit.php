<?php
include_once('koneksi.php');

$kode = $_GET['kode'];
$krs = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT * FROM krs WHERE kode='$kode'"));
$mahasiswa = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT * FROM mahasiswa WHERE nim='{$krs['nim']}'"));
$matkul = mysqli_query($mysqli, "SELECT * FROM matkul ORDER BY nama ASC");

// Ambil mata kuliah yang sudah dipilih sebelumnya
$selected = [];
$detail = mysqli_query($mysqli, "SELECT kode_matkul FROM krs_detail WHERE kode_krs='$kode'");
while ($d = mysqli_fetch_assoc($detail)) {
  $selected[] = $d['kode_matkul'];
}
?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container-fluid mt-4">
  <div class="card card-warning card-outline shadow">
    <div class="card-header bg-warning text-dark">
      <h5><i class="fas fa-edit"></i> Edit KRS (<?= htmlspecialchars($mahasiswa['nama']); ?>)</h5>
    </div>

    <form action="krs/update.php" method="POST">
      <input type="hidden" name="kode" value="<?= htmlspecialchars($kode); ?>">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label fw-bold">Mahasiswa</label>
          <input type="text" class="form-control" value="<?= htmlspecialchars($mahasiswa['nama']); ?>" readonly>
        </div>

        <!-- Pilihan Mata Kuliah dengan Checkbox -->
        <div class="mt-4">
          <label class="form-label fw-bold">Pilih Mata Kuliah</label>
          <div class="row">
            <?php while ($mk = mysqli_fetch_assoc($matkul)) {
              $kodeMk = $mk['kode_matkul'];
              $isSelected = in_array($kodeMk, $selected);
            ?>
              <div class="col-md-4">
                <div class="form-check mb-2">
                  <input 
                    class="form-check-input"
                    type="checkbox"
                    name="kode_matkul[]" 
                    value="<?= $kodeMk; ?>" 
                    id="mk_<?= $kodeMk; ?>"
                    <?= $isSelected ? 'checked' : ''; ?>  <!-- centang jika sudah dipilih -->
                  >
                  <label class="form-check-label" for="mk_<?= $kodeMk; ?>">
                    <?= htmlspecialchars($mk['kode_matkul'] . ' - ' . $mk['nama']); ?>
                  </label>
                </div>
              </div>
            <?php } ?>
          </div>
          <div class="form-text text-muted">Centang atau hilangkan centang sesuai mata kuliah yang diambil.</div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
        <a href="index.php?page=krs_read" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
