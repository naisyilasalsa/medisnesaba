<h2>Edit Anggota</h2>

<form method="post">
    <label>Nama:</label>
    <input type="text" name="nama" value="<?= $anggota->nama ?>" required><br>

    <label>Kelas:</label>
    <input type="text" name="kelas" value="<?= $anggota->kelas ?>" required><br>

    <label>Angkatan:</label>
    <select name="angkatan">
        <option value="23" <?= ($anggota->angkatan == 23) ? 'selected' : '' ?>>Angkatan 23</option>
        <option value="24" <?= ($anggota->angkatan == 24) ? 'selected' : '' ?>>Angkatan 24</option>
    </select><br>

    <button type="submit">Simpan</button>
</form>

<a href="<?= base_url('anggota/index/' . $anggota->angkatan) ?>">Kembali</a>
