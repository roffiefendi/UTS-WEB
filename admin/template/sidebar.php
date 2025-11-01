<?php
// Ambil halaman aktif dari URL (contoh: index.php?page=dosen)
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <a href="index.php?page=home" class="brand-link">
            <img src="./assets/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">SI Akademik</span>
        </a>
    </div>
    <!--end::Sidebar Brand-->

    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">

                <!-- ===================== DATA DOSEN ===================== -->
                <li class="nav-item">
                    <a href="index.php?page=dosen" class="nav-link <?= ($page == 'dosen') ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-person-vcard"></i>
                        <p>Data Dosen</p>
                    </a>
                </li>

                <!-- ===================== DATA MAHASISWA ===================== -->
                <li class="nav-item">
                    <a href="index.php?page=mahasiswa" class="nav-link <?= ($page == 'mahasiswa') ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Data Mahasiswa</p>
                    </a>
                </li>

                <!-- ===================== TRANSAKSI AKADEMIK ===================== -->
                <li class="nav-item <?= ($page == 'matkul' || $page == 'krs') ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link <?= ($page == 'matkul' || $page == 'krs') ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-journal-bookmark"></i>
                        <p>
                            Transaksi Akademik
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="index.php?page=matkul" class="nav-link <?= ($page == 'matkul') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Data Matakuliah</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?page=krs" class="nav-link <?= ($page == 'krs') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Data KRS</p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>
