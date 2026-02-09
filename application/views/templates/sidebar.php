<body id="page-top">

    <!-- Page Wrapper -->
    <!-- <div id="wrapper"> -->
    <div id="content-wrapper" class="d-flex flex-column" style="margin-left: 225px;">


        <!-- Sidebar -->
        <!-- <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #FFBF78"> -->

        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar"
            style="background-color: #547792; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; z-index: 1030;">


            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon">
                    <i class="fas #fa-solid fa-user-nurse"></i>
                </div>
                <div class="sidebar-brand-text mx-3">MedisNesaba</div>
            </a>


            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <a class="nav-link" href="<?php echo base_url('profile') ?>">
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('dashboard') ?>">
                    <i class="fas fa-users"></i>
                    <span>Struktur Organisasi</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">


            <!-- Nav Item - Tables -->
            <div class="sidebar-heading">
                MASTER DATA
            </div>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('anggota') ?>">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Anggota PMR</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('sekbid') ?>">
                    <i class="fas fa-fw fa-users"></i>
                    <span>SekBid(Seksi Bidang)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('jadwal_piket') ?>">
                    <i class="fas fa-fw fa-broom"></i>
                    <span>Jadwal Piket</span></a>
            </li>
            <div class="sidebar-heading">
                TRANSAKSI DAN AKTIVITAS
            </div>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('presensi') ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Presensi</span></a>
            </li>

            <!-- dropdown agenda sidebar -->
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('agenda') ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Agenda</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('obat') ?>">
                    <i class="fas fa-fw fa-pills"></i>
                    <span>Pengambilan Obat</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('obat/riwayat') ?>">
                    <i class="fas fa-fw fa-clock"></i>
                    <span>Riwayat Pengambilan Obat</span></a>
            </li>

            <div class="sidebar-heading">
                Dokumentasi
            </div>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('d_piket') ?>">
                    <i class="fas fa-fw fa-money-bill-wave"></i>
                    <span>Dokumentasi Piket</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('dokumentasi_agenda') ?>">
                    <i class="fas fa-fw fa-money-bill-wave"></i>
                    <span>Dokumentasi Agenda</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('dokumentasi_luar_agenda') ?>">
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
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <?php if ($this->session->userdata('nama')): ?>
                        <div class="text-dark font-weight-bold ml-3" style="font-size: 1.3rem;">
                            Hai, <?= $this->session->userdata('nama') ?>
                        </div>
                    <?php endif; ?>

                    <!-- Topbar Search -->
                    <!-- <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form> -->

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


                        <div class="navbar">
                            <ul class="nav navbar-nav navbar-right">
                                

                                <li class="nav-item">
                                    <a class="nav-link" style="color:rgb(20, 126, 207);" href="<?= base_url('obat/keranjang') ?>">
                                        🛒 Obat: <?= isset($jumlah_pesanan) ? $jumlah_pesanan : 0 ?> items
                                    </a>
                                </li>

                                <!-- <li>
                                    <a href="<?= base_url('keranjang') ?>" id="keranjang-link">
                                        🛒 Obat: <span id="jumlah-keranjang"><?= count($this->cart->contents()) ?></span>
                                   </a> -->
                            </ul>

                            <div class="topbar-divider d-none d-sm-block"></div>

                            <ul class="na navbar-nav navbar-right">
                                <?php if ($this->session->userdata('email')) { ?>

                                    <li class="ml-2"><?php echo anchor('auth/logout', 'Logout') ?></li>
                                <?php } else { ?>
                                    <li><?php echo anchor('auth/login', 'Login'); ?></li>

                                <?php } ?>

                            </ul>
                        </div>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <style>
                    /* SCROLLBAR CUSTOM UNTUK SIDEBAR */
                    #accordionSidebar::-webkit-scrollbar {
                        width: 8px;
                    }

                    #accordionSidebar::-webkit-scrollbar-track {
                        background: #547792;
                        /* Warna background track scrollbar */
                    }

                    #accordionSidebar::-webkit-scrollbar-thumb {
                        background-color: #547792;
                        /* Warna scroll thumb */
                        border-radius: 10px;
                        border: 2px solid #547792;
                    }

                    /* Firefox */
                    #accordionSidebar {
                        scrollbar-width: thin;
                        scrollbar-color: #547792 #547792;
                        ;
                    }
                </style>