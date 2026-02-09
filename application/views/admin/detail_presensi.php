<div class="container mt-4">
    <h3>Detail Presensi</h3>

    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Nama Anggota</th>
                <th>Status</th>
                <th>Waktu Presensi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($presensi as $p): ?>
                <tr>
                    <td><?= $p->nama ?></td>
                    <td><?= $p->status ?></td>
                    <td><?= $p->waktu_presensi ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= base_url('admin/presensi/index') ?>" class="btn btn-secondary">Kembali</a>
</div>
