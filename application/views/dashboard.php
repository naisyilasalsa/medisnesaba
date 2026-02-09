<div class="container-fluid">
    <h2 class="text-center">STRUKTUR ORGANISASI PMR WIRA SMK NEGERI 1 BANGIL</h2>

    <div class="row justify-content-center text-center mt-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $pembina['gambar']); ?>" class="card-img-top" alt="<?= $pembina['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Pembina</h6>
                    <h5 class="card-title"><?= $pembina['nama']; ?></h5>
                    <!-- <p class="card-text">Kelas: <?= $pembina['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $pembina['masa_jabatan']; ?></p> -->
                </div>
            </div>
        </div>

         <div class="col-md-3 mb-3">
        <div class="card text-center">
            <img src="<?= base_url('uploads/' . $penanggung_jawab['gambar']); ?>" class="card-img-top" alt="<?= $penanggung_jawab['nama']; ?>">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Penanggung Jawab</h6>
                <h5 class="card-title"><?= $penanggung_jawab['nama']; ?></h5>
                <!-- <p class="card-text">Kelas: <?= $penanggung_jawab['kelas']; ?></p>
                <p class="card-text">Masa Jabatan: <?= $penanggung_jawab['masa_jabatan']; ?></p> -->
            </div>
        </div>
    </div>
    </div>

    <div class="row d-flex justify-content-between text-center mt-4">
        <div class="col-md-3 mb-3">
        <div class="card text-center">
            <img src="<?= base_url('uploads/' . $ketua['gambar']); ?>" class="card-img-top" alt="<?= $ketua['nama']; ?>">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Ketua</h6>
                <h5 class="card-title"><?= $ketua['nama']; ?></h5>
                <p class="card-text">Kelas: <?= $ketua['kelas']; ?></p>
                <p class="card-text">Masa Jabatan: <?= $ketua['masa_jabatan']; ?></p>
            </div>
        </div>
    </div>
         <div class="col-md-3 mb-3">
        <div class="card text-center">
            <img src="<?= base_url('uploads/' . $wakil['gambar']); ?>" class="card-img-top" alt="<?= $wakil['nama']; ?>">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Wakil Ketua</h6>
                <h5 class="card-title"><?= $wakil['nama']; ?></h5>
                <p class="card-text">Kelas: <?= $wakil['kelas']; ?></p>
                <p class="card-text">Masa Jabatan: <?= $wakil['masa_jabatan']; ?></p>
            </div>
        </div>
    </div>

    </div>

    <div class="row justify-content-center">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $sekretaris1['gambar']); ?>" class="card-img-top" alt="<?= $sekretaris1['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Sekretaris 1</h6>
                    <h5 class="card-title"><?= $sekretaris1['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $sekretaris1['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $sekretaris1['masa_jabatan']; ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $sekretaris2['gambar']); ?>" class="card-img-top" alt="<?= $sekretaris2['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Sekretaris 2</h6>
                    <h5 class="card-title"><?= $sekretaris2['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $sekretaris2['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $sekretaris2['masa_jabatan']; ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $bendahara1['gambar']); ?>" class="card-img-top" alt="<?= $bendahara1['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Bendahara 1</h6>
                    <h5 class="card-title"><?= $bendahara1['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $bendahara1['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $bendahara1['masa_jabatan']; ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <img src="<?= base_url('uploads/' . $bendahara2['gambar']); ?>" class="card-img-top" alt="<?= $bendahara2['nama']; ?>">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Bendahara 2</h6>
                    <h5 class="card-title"><?= $bendahara2['nama']; ?></h5>
                    <p class="card-text">Kelas: <?= $bendahara2['kelas']; ?></p>
                    <p class="card-text">Masa Jabatan: <?= $bendahara2['masa_jabatan']; ?></p>
                </div>
            </div>
        </div>
    </div>

</div>