<div class="container mt-5">
    <h3>DETAIL PENGAMBILAN OBAT</h3>

    <?php if (!empty($detail)) : ?>
               <div class="card mt-3 mb-4 shadow">
            <div class="card-body" style="background-color:rgba(179, 200, 207, 0.59);">
                <h5 class="card-title">Tanggal: <?= date('d M Y', strtotime($invoice->tanggal)) ?></h5>


                <p class="card-text">
                        <strong>Keperluan</strong>: <?= $invoice->keperluan ?><br>
                </p>
            </div>
        </div>

        <h5 class="mt-4 mb-3">Obat yang Diambil</h5>
        <div>
            <table class="table table-bordered table-striped text-center table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>NAMA OBAT</th>
                        <th>JUMLAH</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail as $item): ?>
                        <tr>
                            <td><?= $item->nama_obat ?></td>
                            <td><?= $item->jumlah ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Detail tidak ditemukan.</div>
    <?php endif; ?>
    <a href="<?= base_url('admin/invoice') ?>" class="btn btn-secondary">Kembali</a>
</div>