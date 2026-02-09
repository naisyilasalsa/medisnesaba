<!-- views/admin/presensi/index.php -->


<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Presensi Saya</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Presensi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($presensi)) : ?>
                            <tr>
                                <td colspan="3" class="text-center">Belum ada data presensi</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($presensi as $p) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $p['tanggal'] ?></td>
                                    <td><?= $p['status'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


