<h2><?= $sekbid['nama'] ?></h2>

<div class="card">
    <div class="card-body">
        <h4>Anggota</h4>
        <ul>
            <?php foreach ($anggota as $a) : ?>
                <li><?= $a['nama'] ?> - <b><?= $a['jabatan'] ?></b></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <h4>Program Kerja</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Proker</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proker as $p) : ?>
                    <tr>
                        <td><?= $p['nama'] ?></td>
                        <td><?= $p['status'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
