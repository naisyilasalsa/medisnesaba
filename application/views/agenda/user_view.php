<div class="container-fluid text-center">
    <h3>DAFTAR AGENDA</h3>

    <?php if (!empty($agenda)): ?>
        <form method="get" action="<?= base_url('agenda'); ?>" class="mb-3">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Cari agenda..." value="<?= htmlspecialchars($this->input->get('q')) ?>">
                <div class="input-group-append">
                    <button class="btn" style="background-color:rgba(84, 119, 146, 0.62); color: white" type="submit">Cari</button>

                    <?php if (!empty($this->input->get('q'))): ?>
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='<?= base_url('agenda'); ?>'">Reset</button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
        <div class="row justify-content-center">
            <?php foreach ($agenda as $item): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm" style="background-color:rgba(148, 180, 193, 0.59);">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['kegiatan']); ?></h5>
                            <hr>
                            <p class="card-text"><strong>Tempat:</strong> <?= htmlspecialchars($item['tempat']); ?></p>
                            <p class="card-text"><strong>Waktu:</strong> <?= htmlspecialchars($item['waktu']); ?></p>
                            <p class="card-text"><strong>Tanggal:</strong> <?= htmlspecialchars($item['tanggal']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-dark" role="alert">
            Belum ada agenda yang terdaftar.
        </div>
    <?php endif; ?>
</div>