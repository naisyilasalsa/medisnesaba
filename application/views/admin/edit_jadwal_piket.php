<!-- <div class="container-fluid">
	<h2>Edit Jadwal Piket</h2>

<form action="<?= base_url('admin/jadwal_piket/update') ?>" method="post">
    <input type="hidden" name="id" value="<?= $jadwal->id ?>">

    <label>Hari</label>
    <input type="text" name="hari" class="form-control" value="<?= $jadwal->hari ?>">

    <label>Nama Anggota</label>
    <textarea name="nama_siswa" rows="4" style="width: 100%; padding: 5px;"><?= $jadwal->nama_siswa ?></textarea>

    <button type="submit" style="margin-top: 10px; background: #007BFF; color: white; padding: 8px; border: none; border-radius: 5px;">
        Simpan
    </button>
</form>
</div> -->

<div class="modal-body">
    <label for="nama_siswa">Nama Siswa</label>
    <select id="nama_siswa" name="nama_siswa[]" class="form-control select2" multiple="multiple" style="width: 100%;">
        <!-- Data anggota PMR akan diisi dengan PHP -->
        <?php foreach ($anggota as $a) : ?>
            <option value="<?= $a['id_anggota']; ?>"><?= $a['nama_lengkap']; ?></option>
        <?php endforeach; ?>
    </select>
</div>
