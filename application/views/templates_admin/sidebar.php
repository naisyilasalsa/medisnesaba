<body id="page-top">


    <!-- jQuery & Select2 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> -->

    <!-- Bootstrap 5 JavaScript -->

    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->



    <!-- Page Wrapper -->
    <!-- <div id="wrapper"> -->
    <div id="content-wrapper" class="d-flex flex-column" style="margin-left: 225px;">

        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar"
            style="background-color: #547792; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; z-index: 1030;">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon">
                    <i class="fas #fa-solid fa-user-nurse"></i>
                </div>
                <div class="sidebar-brand-text mx-3">MedisNesaba</div>
            </a>


            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Heading -->


            <!-- Nav Item - Dashboard -->

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/dashboard') ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/admin') ?>">
                    <i class="fas fa-users"></i>
                    <span>Struktur Organisasi</span></a>
            </li>


            <div class="sidebar-heading">
                Manajemen Akun
            </div>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/profil') ?>">
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('pengguna') ?>">
                    <i class="fas fa-users"></i>
                    <span>Daftar Pengguna</span></a>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Master Data
            </div>

            <!-- Nav Item - Tables -->

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/anggota') ?>">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Anggota</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/sekbid1') ?>">
                    <i class="fas fa-fw fa-users"></i>
                    <span>SekBid (Seksi Bidang)</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/obat') ?>">
                    <i class="fas fa-fw fa-pills"></i>
                    <span>Master Obat</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('try_jadwal') ?>">
                    <i class="fas fa-fw fa-broom"></i>
                    <span>Jadwal Piket</span></a>
            </li>


            <!-- Heading -->
            <div class="sidebar-heading">
                Transaksi dan AKtivitas
            </div>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/presensi') ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Presensi</span></a>
            </li>

            <!-- dropdown agenda sidebar -->
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/Agenda') ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Agenda</span></a>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/invoice') ?>">
                    <i class="fas fa-fw fa-clock"></i>
                    <span>Riwayat Pengambilan Obat</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/tagihan') ?>">
                    <i class="fas fa-fw fa-money-bill-wave"></i>
                    <span>Tagihan Kas</span></a>
            </li>



            <!-- Heading -->
            <div class="sidebar-heading">
                Dokumentasi
            </div>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/d_piket') ?>">
                    <i class="fas fa-fw fa-money-bill-wave"></i>
                    <span>Dokumentasi Piket</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/dokumentasi_agenda') ?>">
                    <i class="fas fa-fw fa-money-bill-wave"></i>
                    <span>Dokumentasi Agenda</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('admin/dokumentasi_luar_agenda') ?>">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Dokumentasi Kegiatan Luar Agenda</span></a>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4   static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <?php if ($this->session->userdata('nama')): ?>
                        <div class="text-dark font-weight-bold ml-3" style="font-size: 1.3rem;">
                            Hai, <?= $this->session->userdata('nama') ?>
                        </div>
                    <?php endif; ?>

                    

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>


                        <div class="navbar d-flex justify-content-between align-items-center px-3">
                            <!-- KIRI: Nama -->
                            <li class="nav-item text-dark my-auto">
                                <?= $this->session->userdata('role_id') == 1 ? 'Admin' : 'Siswa' ?>
                            </li>

                            <!-- KANAN: Divider dan Logout -->
                            <div class="d-flex align-items-center">
                                <div class="topbar-divider d-none d-sm-block"></div>

                                <ul class="navbar-nav navbar-right">
                                    <?php if ($this->session->userdata('email')): ?>
                                        <li class="nav-item">
                                            <?= anchor('auth/logout', 'Logout'); ?>
                                        </li>
                                    <?php else: ?>
                                        <li class="nav-item">
                                            <?= anchor('auth/login', 'Login'); ?>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>


                    </ul>

                </nav>
                <!-- End of Topbar -->