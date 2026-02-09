<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<!-- Lightbox CSS -->
<!-- <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/css/lightbox.min.css" rel="stylesheet"> -->
<!-- Lightbox2 CSS -->
<link href="<?= base_url('assets/lightbox2/css/lightbox.min.css') ?>" rel="stylesheet">
<div class="container-fluid">
    <h2 class="text-center">DAFTAR OBAT</h2>
    <?php if (!empty($obat)) : ?>
        <form method="get" action="<?= base_url(uri: 'obat'); ?>" class="mb-3">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Cari obat..." value="<?= htmlspecialchars($this->input->get('q')) ?>">
                <div class="input-group-append">
                    <button class="btn" style="background-color:rgba(84, 119, 146, 0.62); color: white" type="submit">Cari</button>

                    <?php if (!empty($this->input->get('q'))): ?>
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='<?= base_url('obat'); ?>'">Reset</button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
        <div class="row">

            <?php foreach ($obat as $o) : ?>
                <?php
                $tglKadaluarsa = new DateTime($o->tanggal_kadaluarsa);
                $today = new DateTime();
                $interval = $today->diff($tglKadaluarsa)->days;

                // 🚫 Skip jika kadaluarsa
                if ($tglKadaluarsa < $today) {
                    continue;
                }

                // 🚫 Skip jika stok kosong atau negatif
                if ((int)$o->stok <= 0) {
                    continue;
                }

                // Tambahan styling (opsional)
                $classCard = '';
                if ($interval <= 30) {
                    $classCard = 'segera-kadaluarsa';
                }
                ?>

                <div class="col-md-4">
                    <div class="card <?= $classCard ?> ml-3 mb-3" style="width: 16rem;">
                        <a href="<?= base_url('uploads/' . $o->gambar); ?>" data-lightbox="obat" data-title="<?= $o->nama_obat ?>">
                            <img src="<?= base_url('uploads/' . $o->gambar); ?>" class="card-img-top" alt="<?= $o->nama_obat ?>">
                        </a>

                        <div class="card-body">
                            <h5 class="card-title mb-1"><?= $o->nama_obat ?></h5>
                            <small>
                                <p class="card-text"><?= $o->fungsi ?></p>
                            </small><br>
                            <small>
                                <p class="card-text">Tanggal Kadaluarsa: <?= date('d M Y', strtotime($o->tanggal_kadaluarsa)) ?></p>
                            </small>
                            <p class="badge badge-pill mb-3" style="background-color:rgb(162, 203, 235);">
                                <strong>Stok:</strong> <?= $o->stok ?>
                            </p><br>

                            <?= anchor('obat/tambah_ke_keranjang/' . $o->id, '<div class="btn btn-sm" style="background-color: #547792; color:white;">Ambil Obat</div>') ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>


        </div>
    <?php else : ?>
        <div class="alert alert-dark" role="alert">
            Belum ada obat yang terdaftar.
        </div>
    <?php endif; ?>
</div>

<style>
    .kadaluarsa {
        background-color: #f8d7da !important;
        border: 1px solid #dc3545;
    }

    .segera-kadaluarsa {
        background-color: #fff3cd !important;
        border: 1px solid #ffc107;
    }
</style>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="<?= base_url('assets/lightbox2/js/lightbox.min.js') ?>"></script>
<script>
    $(document).ready(function() {
        $('a[href^="#obat-"]').on('click', function(e) {
            e.preventDefault();

            var target = $($(this).attr('href'));

            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 600);

                // Hapus highlight dari baris lain (opsional)
                $('tr').find('td').removeClass('highlighted');

                // Tambahkan highlight ke semua <td> dalam <tr>
                target.find('td').addClass('highlighted');

                // Hilangkan highlight setelah 2 detik
                setTimeout(function() {
                    target.find('td').removeClass('highlighted');
                }, 2000);
            }
        });
    });
</script>