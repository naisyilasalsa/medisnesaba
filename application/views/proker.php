<div class="container-fluid">
    <h3 class="text-center">DAFTAR PROGRAM KERJA</h3>
    <br>

    <?php if (!empty($proker)) : ?>
        <form method="get" action="<?= base_url('proker'); ?>" class="mb-3">
                         <div class="input-group">
                             <input type="text" name="q" class="form-control" placeholder="Cari proker..." value="<?= htmlspecialchars($this->input->get('q')) ?>">
                             <div class="input-group-append">
                                 <button class="btn" style="background-color:rgba(84, 119, 146, 0.62); color: white" type="submit">Cari</button>

                                 <?php if (!empty($this->input->get('q'))): ?>
                                     <button type="button" class="btn btn-secondary" onclick="window.location.href='<?= base_url('proker'); ?>'">Reset</button>
                                 <?php endif; ?>
                             </div>
                         </div>
                     </form>
        <div class="row justify-content-center">
            <?php foreach ($proker as $p) : ?>
                <div class="card ml-3 mb-3" style="width: 16rem; text-align: center; background-color: rgba(148, 180, 193, 0.59);">
                    <div class="card-body">
                        
                        <h5 class="card-title"><?= $p->nama_kegiatan; ?></h5>
                        <hr style="border-top: 0 8px solid gray; margin: 8px 0;">
                        <p><strong>Tanggal:</strong> <?= $p->tanggal; ?></p>
                        <p><strong>Pelaksana:</strong> <?= $p->pelaksana; ?></p>
                        <p><strong>Indikator:</strong> <?= $p->indikator; ?></p>
                        <p><strong>Tempat:</strong> <?= $p->tempat; ?></p>
                        <hr style="border-top: 0 8px solid gray; margin: 8px 0;">
                        <p><strong>Status:</strong>
                            <?php if ($p->status == 'Telah Dilaksanakan/Selesai'): ?>
                                <span class="badge" style="background: #547792; color: white;"><?= $p->status ?></span>
                            <?php else: ?>
                                <span class="badge badge-warning"><?= $p->status ?></span>
                            <?php endif; ?>
                        </p>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p class="text-center">Belum ada program kerja untuk seksi bidang ini.</p>
    <?php endif; ?>

    <div class=" mt-3">
        <a href="<?= base_url('sekbid/index'); ?>" class="btn btn-secondary">Kembali</a>
    </div>
</div>