<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Input Presensi</h1>

  <?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('sukses'); ?></div>
  <?php elseif ($this->session->flashdata('gagal')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('gagal'); ?></div>
  <?php endif; ?>

  <form action="<?= base_url('admin/presensi/simpan') ?>" method="post">
    <div class="form-group">
      <label for="id_agenda">Pilih Agenda</label>
      <select name="id_agenda" class="form-control" required>
        <option value="">-- Pilih Agenda --</option>
        <?php foreach ($agendas as $agenda): ?>
          <option value="<?= $agenda->id_agenda ?>">
            <?= $agenda->tanggal ?> - <?= $agenda->kegiatan ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover mt-4">
        <thead class="thead-light">
          <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alpha</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($anggota as $a): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $a->nama_lengkap ?></td>
              <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alpha'] as $status): ?>
                <td>
                  <input type="radio" name="status[<?= $a->id_anggota ?>]" value="<?= $status ?>" required>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Simpan Presensi</button>
  </form>
</div>
