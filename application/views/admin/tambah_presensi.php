<div class="container mt-4">
    <h3>Tambah Presensi untuk: <?= $agenda->kegiatan ?></h3>

    <form action="<?= base_url('admin/presensi/simpan_presensi_dari_agenda') ?>" method="post">
        <input type="hidden" name="id_agenda" value="<?= $agenda->id_agenda ?>">

        <table class="table table-bordered shadow-sm mt-3">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Jurusan</th>
                    <th>Angkatan</th>
                    <th>Status Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($anggota as $a): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $a['nama_lengkap'] ?></td>
                    <td><?= $a['jurusan'] ?></td>
                    <td><?= $a['angkatan'] ?></td>
                    <td>
                        <input type="hidden" name="id_anggota[]" value="<?= $a['id_anggota'] ?>">
                        <select name="status[]" class="form-select">
                            <option value="hadir">Hadir</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin">Izin</option>
                            <option value="alpa">Alpha</option>
                        </select>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" class="btn btn-success">Simpan Presensi</button>
    </form>
</div>