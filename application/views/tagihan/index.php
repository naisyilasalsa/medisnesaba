<div class="container mt-4">
    <h3>Daftar Tagihan Kas</h3>
    <table class="table table-striped table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Tagihan</th>
                <th>Tanggal</th>
                <th>Angkatan</th>
                <th>Jumlah (Rp)</th>
                <th>Keterangan</th>
                <th>Status Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($tagihan as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['judul']; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                    <td><?= $row['angkatan']; ?></td>
                    <td><?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                    <td><?= $row['keterangan'] ?: '-'; ?></td>
                    <td>
                        <?php if ($row['status_bayar'] == 'Lunas'): ?>
                            <span class="badge badge-success">Lunas</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Belum</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>
