<div class="container-fluid">
    <h3 class="mb-4">Form Pengambilan Obat</h3>

    <div class="mb-3">
        <label class="form-label"><strong>Nama Siswa</strong></label>
        <input type="text" class="form-control" value="<?= $user->nama ?>" readonly>
        <label class="form-label"><strong>Angkatan</strong></label>
        <input type="text" class="form-control" value="<?= $user->angkatan ?>" readonly>
        <label class="form-label"><strong>Jurusan</strong></label>
        <input type="text" class="form-control" value="<?= $user->jurusan ?>" readonly>
    </div>

    <div class="table-responsive mb-4">
        <table class="table table-bordered table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>Nama Obat</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($keranjang as $item): ?>
                    <tr>
                        <td><?= $item->nama_obat ?></td>
                        <td><?= $item->jumlah ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <form action="<?= base_url('obat/simpan_pengambilan') ?>" method="post">
        <div class="mb-3">
            <label for="keperluan" class="form-label"><strong>Keperluan Pengambilan</strong></label>
            <textarea name="keperluan" class="form-control" rows="3" required></textarea>
        </div>
        <a href="<?= base_url('obat/keranjang') ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn" style="background-color:rgb(52, 79, 100); color:white;">Simpan dan Ambil Obat</button>
    </form>
</div>
