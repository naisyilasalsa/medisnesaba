<div class="container mt-4">
  <h4>Edit Agenda</h4>
  <form action="<?= base_url('admin/agenda/update/' . $agenda['no']) ?>" method="post">
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" value="<?= $agenda['tanggal'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Waktu</label>
      <input type="text" name="waktu" class="form-control" value="<?= $agenda['waktu'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Kegiatan</label>
      <input type="text" name="kegiatan" class="form-control" value="<?= $agenda['kegiatan'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Tempat</label>
      <input type="text" name="tempat" class="form-control" value="<?= $agenda['tempat'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Materi</label>
      <input type="text" name="materi" class="form-control" value="<?= $agenda['materi'] ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="<?= base_url('admin/agenda') ?>" class="btn btn-secondary">Kembali</a>
  </form>
</div>
