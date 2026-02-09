<div class="container mt-4">
    <h3>Tambah Obat</h3>
    <form action="<?= base_url('obat/tambah_aksi') ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Fungsi</label>
            <textarea name="fungsi" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Tambah Obat</button>
    </form>
</div>
