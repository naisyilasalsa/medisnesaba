<div class="container-fluid">

    <div class="card text-center shadow">
        <div class="card-body">
            <?php if (!empty($dokumentasi)) : ?>
                <h4>DOKUMENTASI TERBARU</h4>
                <div id="carouselDokumentasi" class="carousel slide" data-ride="carousel" style="max-width: 700px; margin: auto;">
                    <div class="carousel-inner">
                        <?php foreach ($dokumentasi as $i => $dok):
                            $files = explode(',', $dok->gambar);
                            foreach ($files as $j => $file): ?>
                                <div class="carousel-item <?= ($i == 0 && $j == 0) ? 'active' : '' ?>">
                                    <img src="<?= base_url('uploads/' . $file) ?>"
                                        class="d-block w-100 img-fluid rounded"
                                        alt="<?= $dok->nama_kegiatan ?>"
                                        style="height: 350px; object-fit: cover; object-position: center;">
                                    <div class="carousel-caption bg-dark bg-opacity-50 text-white rounded p-2">
                                        <h5 class="mb-1"><?= $dok->nama_kegiatan ?></h5>
                                        <small><?= $dok->keterangan ?></small>
                                    </div>
                                </div>
                        <?php endforeach;
                        endforeach; ?>

                    </div>
                    <a class="carousel-control-prev" href="#carouselDokumentasi" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Sebelumnya</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselDokumentasi" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Berikutnya</span>
                    </a>
                </div>
            <?php else : ?>
                <p>Belum ada dokumentasi terbaru</p>
            <?php endif; ?>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100 py-2 px-3" style="border-left: 4px solid #547792;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <?php if (!empty($jumlah_anggota)) : ?>
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold mb-1" style="color: black;">ANGGOTA: </div>
                                <div class="h5 mb-0 font-weight-bold" style="color: black;"><?= $jumlah_anggota ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        <?php else : ?>
                            <p>Belum ada anggota.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100 py-2 px-3" style="border-left: 4px solid #547792;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <?php if (!empty($jumlah_user)) : ?>
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold mb-1" style="color: black;">USER: </div>
                                <div class="h5 mb-0 font-weight-bold" style="color: black;"><?= $jumlah_user ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user fa-2x text-gray-300"></i>
                            </div>
                        <?php else : ?>
                            <p>Belum ada user.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100 py-2 px-3" style="border-left: 4px solid #547792;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <?php if (!empty($jumlah_admin)) : ?>
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold mb-1" style="color: black;">ADMIN: </div>
                                <div class="h5 mb-0 font-weight-bold" style="color: black;"><?= $jumlah_admin ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-check fa-2x text-gray-300"></i>
                            </div>
                        <?php else : ?>
                            <p>Belum ada admin.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card shadow h-100 py-2 px-3" style="border-left: 4px solid #547792;">
                <div class="card-body">

                    <h4>Agenda Bulan Ini:</h4>
                    <?php if (!empty($agenda_bulan_ini)) : ?>
                        <ul class="list-group">
                            <?php foreach ($agenda_bulan_ini as $agenda): ?>
                                <li class="list-group-item">
                                    <?= date('d M Y', strtotime($agenda->tanggal)) ?> - <strong><?= $agenda->kegiatan ?></strong>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p>Tidak ada agenda di bulan ini.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card shadow h-100 py-2 px-3" style="border-left: 4px solid #547792;">
                <div class="card-body">
                    <h4>Login Terakhir:</h4>
                    <?= $login_terakhir->email ?> (<?= $login_terakhir->role_id == 1 ? 'Admin' : 'User' ?>) <br>
                    pada <?= date('d M Y H:i:s', strtotime($login_terakhir->last_login)) ?>
                </div>
            </div>
        </div>
    </div>
</div>

