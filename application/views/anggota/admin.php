<h2>Kelola Data Anggota PMR Angkatan <?= $angkatan ? $angkatan : 'Semua'; ?></h2>
<a href="<?= base_url('anggota/tambah'); ?>">+ Tambah Anggota</a>
<table border="1" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Angkatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($anggota as $a): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $a['nama']; ?></td>
            <td><?= $a['kelas']; ?></td>
            <td><?= $a['angkatan']; ?></td>
            <td>
                <a href="<?= base_url('anggota/edit/'.$a['id']); ?>">Edit</a> |
                <a href="<?= base_url('anggota/hapus/'.$a['id']); ?>" onclick="return confirm('Hapus anggota ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
