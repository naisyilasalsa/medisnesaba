<div class="container mt-4">
    <h2 class="text-center">PRESENSI AGENDA</h2>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <?php if (empty($agenda_presensi)): ?>
        <div class="alert alert-dark">Belum ada data presensi yang tersedia.</div>
    <?php else: ?>
        <div class="row justify-content-center">
            <?php foreach ($agenda_presensi as $p): ?>
                <div class="card m-3 shadow-sm" style="width: 18rem; background-color: rgba(148, 180, 193, 0.59);">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $p->kegiatan ?></h5>

                        <p class="card-text mb-1"><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($p->tanggal)) ?></p>
                        <hr style="border-top: 0 8px solid gray; margin: 8px 0;">
                        <div class="text-center mt-3 mb-3" style="line-height: 1.8;">
                            <p><strong>Hadir:</strong> <?= $p->hadir ?> Siswa</p>
                            <p><strong>Sakit:</strong> <?= $p->sakit ?> Siswa</p>
                            <p><strong>Izin:</strong> <?= $p->izin ?> Siswa</p>
                            <p><strong>Alpha:</strong> <?= $p->alpa ?> Siswa</p>
                        </div>

                        <hr style="border-top: 0 8px solid gray; margin: 8px 0;">
                        <a href="<?= base_url('presensi/detail/' . $p->id_agenda) ?>"
                            class="btn btn-sm"
                            style="background-color: #547792; color: white;">
                            Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>