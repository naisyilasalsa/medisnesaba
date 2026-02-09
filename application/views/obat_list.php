<div class="container-fluid">
    <h2 class="text-center">Daftar Obat</h2>
    <?php if (!empty($obat)) : ?>
        <div class="row">
            <?php foreach ($obat as $o) : ?>
                <?php
                // Konversi tanggal kadaluarsa jadi objek DateTime (pastikan format sesuai database)
                $today = new DateTime();
                $exp   = new DateTime($o->tanggal_kadaluarsa);

                // Bandingkan hanya tanggal, bukan waktu
                if ($exp->format('Y-m-d') < $today->format('Y-m-d')) {
                    continue;
                }

                ?>


                <?php if ($o->stok > 0): ?>
                    <div class="col-md-4 d-flex justify-content-center">
                        <div class="card mb-3" style="width: 16rem;">
                            <img src="<?= base_url('uploads/' . $o->gambar); ?>" class="card-img-top" alt="<?= $o->nama_obat ?>">
                            <div class="card-body text-center">
                                <h5 class="card-title mb-1"><?= $o->nama_obat ?></h5>
                                <small>
                                    <p class="card-text"><?= $o->fungsi ?></p>
                                </small>
                                <p class="badge badge-pill badge-success mb-3">
                                    <strong>Stok:</strong> <?= $o->stok ?>
                                </p><br>
                                <?= anchor('obat/tambah_ke_keranjang/' . $o->id, '<div class="btn btn-sm btn-primary">Detail</div>') ?>
                                <?= anchor('obat/tambah_ke_keranjang/' . $o->id, '<div class="btn btn-sm btn-success mt-1">Ambil Obat</div>') ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-dark">Belum ada obat yang terdaftar.</div>
    <?php endif; ?>
</div>