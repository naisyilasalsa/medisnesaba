<div class="container-fluid">
  <h2 class="text-center">SEKSI BIDANG (SEKBID)</h2>
  <?php if (!empty($sekbid)) : ?>
    <br>
    <form method="get" action="<?= base_url('sekbid'); ?>" class="mb-3">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari nama sekbid..." value="<?= htmlspecialchars($this->input->get('q')) ?>">
        <div class="input-group-append">
          <button class="btn" style="background-color:rgba(84, 119, 146, 0.62); color: white" type="submit">Cari</button>

          <?php if (!empty($this->input->get('q'))): ?>
            <button type="button" class="btn btn-secondary" onclick="window.location.href='<?= base_url('sekbid'); ?>'">Reset</button>
          <?php endif; ?>
        </div>
      </div>
    </form>
    <div class="row justify-content-center">
      <?php foreach ($sekbid as $item): ?>
        <div class="card ml-3 mb-3" style="width: 16rem; text-align: center; background-color:rgba(148, 180, 193, 0.59);">
          <div class="card-body">
            <h5 class="text-center"><?= $item->nama_sekbid ?></h2>
              <!--  <hr style="border-top: 1px solid gray; margin: 5px 0;"> -->

              <hr style="border-top: 0 8px solid gray; margin: 8px 0;">

              <h6>CO: <?= $item->co ?></h3>
                <hr style="border-top: 0 8px solid gray; margin: 8px 0;">
                <h6>Anggota: </h6>

                <?php
                $anggota = explode("\n", trim($item->anggota)); // Memisahkan berdasarkan ENTER
                echo $anggota[0]; // Nama pertama
                if (count($anggota) > 1) {
                  echo '<br>' . implode('<br>', array_slice($anggota, 1)); // Nama kedua ke bawah
                }
                ?>

                <hr style="border-top: 0 8px solid gray; margin: 8px 0;">

                <a href="<?= base_url('proker/index/' . $item->id_sekbid) ?>"
                  style="display: inline-block; margin-top: 10px; padding: 5px 10px; background: #547792; color: white; text-decoration: none; border-radius: 5px;">
                  Lihat Proker
                </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else : ?>
    <div class="alert alert-dark" role="alert">
      Belum ada daftar sekbid.
    </div>
  <?php endif; ?>
</div>