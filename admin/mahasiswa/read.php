<div class="container-fluid">
    <!--begin::Row-->
    <div class="row g-4">
        <div class="col-12">
            <div class="card card-info card-outline mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title">Daftar Data Mahasiswa</div>
                    <a href="index.php?page=mahasiswa_input" class="btn btn-info btn-sm">+ Tambah Mahasiswa</a>
                </div>

                <div class="card-body">
                    <?php
                    include_once('koneksi.php');
                    $sql = "SELECT * FROM mahasiswa ORDER BY nim ASC";
                    $result = mysqli_query($mysqli, $sql);

                    if (mysqli_num_rows($result) > 0) {
                    ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-info text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Gender</th>
                                        <th>No. HP</th>
                                        <th>NIDN Dosen</th>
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
                                            <td><?= $row['nim'] ?></td>
                                            <td><?= $row['nama'] ?></td>
                                            <td class="text-center"><?= $row['gender'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                            <td><?= $row['no_hp'] ?></td>
                                            <td><?= $row['nidn'] ?></td>
                                            <td class="text-center">
                                                <a href="index.php?page=mahasiswa_edit&nim=<?= $row['nim'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                                <a href="index.php?page=mahasiswa_hapus&nim=<?= $row['nim'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    } else {
                        echo "<div class='alert alert-warning'>Belum ada data mahasiswa yang tersimpan.</div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
