<?php
include_once('koneksi.php');
$nidn = $_GET['nidn'];
$query = "SELECT * FROM dosen WHERE nidn='$nidn'";
$result = mysqli_query($mysqli, $query);
$data = mysqli_fetch_assoc($result);
?>

<div class="container-fluid mt-4">
    <div class="card card-warning card-outline shadow">
        <div class="card-header bg-warning text-white">
            <h5><i class="fas fa-edit"></i> Edit Data Dosen</h5>
        </div>

        <form action="index.php?page=dosen_update" method="POST" class="needs-validation" novalidate>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIDN</label>
                        <input type="text" name="nidn" class="form-control" value="<?= $data['nidn']; ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Dosen</label>
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="L" <?= $data['gender']=='L'?'selected':''; ?>>Laki-laki</option>
                            <option value="P" <?= $data['gender']=='P'?'selected':''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp']; ?>" required>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
