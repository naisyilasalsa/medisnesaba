<div class="container-fluid">
    <h2 class="text-center">JADWAL PIKET UKS</h2>
    <br>
    <?php if (!empty($jadwal)) : ?>
        <div class="row">
            <?php foreach ($jadwal as $item): ?>
                <div class="card ml-3 mb-3" style="width: 16rem; text-align: center; background-color:rgba(148, 180, 193, 0.59);">
                    <div class="card-body">
                        <h2 class="text-center"><?= $item->hari ?></h2>
                        <!--  <p><strong>Kelas 10:</strong></p>
        <p> <?= $item->kelas10 ?></p> -->
                        <?php
                        $nama_siswa = explode("\n", trim($item->nama_siswa)); // Memisahkan berdasarkan ENTER
                        echo $nama_siswa[0]; // Nama pertama
                        if (count($nama_siswa) > 1) {
                            echo '<br>' . implode('<br>', array_slice($nama_siswa, 1)); // Nama kedua ke bawah
                        }
                        ?>
                        </p>
                        <!--  <p><strong>Kelas 11:</strong> <?= $item->kelas11 ?></p> -->
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    <?php else : ?>
        <div class="alert alert-dark" role="alert">
            Belum ada jadwal piket.
        </div>
    <?php endif; ?>
</div>