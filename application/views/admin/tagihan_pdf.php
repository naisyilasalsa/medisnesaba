<?php if (!empty($tagihan)): ?>
    <h3>Rekap Pembayaran - <?= $tagihan['judul'] ?></h3>
    <p>Tanggal: <?= $tagihan['tanggal'] ?> | Angkatan: <?= $tagihan['angkatan'] ?></p>
<?php else: ?>
    <p>Data tagihan tidak tersedia.</p>
<?php endif; ?>

<table border="1" cellspacing="0" cellpadding="4" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($pembayaran) && is_array($pembayaran)): ?>
            <?php $no = 1; foreach ($pembayaran as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_lengkap'] ?></td>
                <td><?= $row['jurusan'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Tidak ada data pembayaran.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
