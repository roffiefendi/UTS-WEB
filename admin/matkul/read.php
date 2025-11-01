<?php
include_once('koneksi.php');
$sql = "SELECT * FROM matkul ORDER BY kode_matkul ASC";
$result = mysqli_query($mysqli, $sql);
?>

<div class="container-fluid">
    <!--begin::Row-->
    <div class="row g-4">
        <div class="col-12">
            <div class="card card-info card-outline mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title">Daftar Data Mata Kuliah</div>
                    <a href="index.php?page=matkul_input" class="btn btn-info btn-sm">
                        + Tambah Mata Kuliah
                    </a>
                </div>

                <div class="card-body">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                    ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-info text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Mata Kuliah</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th>SKS</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td><?= $row['kode_matkul'] ?></td>
                                            <td><?= $row['nama'] ?></td>
                                            <td class="text-center"><?= $row['sks'] ?></td>
                                            <td class="text-center">
                                                <a href="index.php?page=matkul_edit&kode_matkul=<?= $row['kode_matkul'] ?>" class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>
                                                <a href="index.php?page=matkul_hapus&kode_matkul=<?= $row['kode_matkul'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    } else {
                        echo "<div class='alert alert-warning'>Belum ada data mata kuliah yang tersimpan.</div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
