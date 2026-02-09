<?php
$this->load->view('templates_admin/header') ;
$this->load->view('templates_admin/sidebar') ;
?>


<div class="container-fluid">
  <div class="container mt-4">
    <h2 class="text-center">Jadwal Piket UKS</h2>

    <!-- Tambahkan CSS Select2 -->
<!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" /> -->

<!-- Tambahkan JS Select2 -->



    <!-- Tombol Tambah Jadwal -->
    <button class="btn mb-3" style="background-color: #547792; color: #FFF1D5;"
 data-bs-toggle="modal" data-bs-target="#addModal">Tambah Jadwal</button>

    <!-- Tabel Jadwal Piket -->
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Hari</th>
          <th>Nama Siswa</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($jadwal as $j): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $j->hari; ?></td>
          <td>
            <?php foreach (explode("\n", $j->nama_siswa) as $siswa): ?>
              <span class="badge bg-success"><?= $siswa; ?></span>
            <?php endforeach; ?>
          </td>
          <td>
            <button class="btn style="background-color: #FFCF50;"
 btn-edit" 
                  data-id="<?= $j->id_jadwal; ?>" 
                  data-hari="<?= $j->hari; ?>" 
                  data-nama="<?= htmlspecialchars($j->nama_siswa); ?>" 
                  data-bs-toggle="modal" 
                  data-bs-target="#editModal">Edit</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #547792; color: #FFF1D5;"
>
        <h5 class="modal-title">Tambah Jadwal Piket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('admin/jadwal_piket/tambah') ?>" method="post">
          <div class="form-group">
            <label for="hari">Hari</label>
            <select name="hari" class="form-control">
              <option>Sabtu</option>
            </select>
          </div>
          <div class="form-group">

            <label for="nama_siswa">Nama Siswa</label>
<select id="modalSelectUser" name="nama_siswa[]" class="form-control" multiple required>
                        <?php foreach ($anggota as $a): ?>
                            <option value="<?= $a->nama_lengkap; ?>"><?= $a->nama_lengkap; ?></option>
                        <?php endforeach; ?>
                    </select>

          </div>
          <div class="modal-footer">
          <button type="submit" class="btn" style="background-color: #547792; color: #FFF1D5;"
>Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<!--- Modal Edit Jadwal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #547792; color: #FFF1D5;"
>
        <h5 class="modal-title"><i class="fas fa-plus fa-sm"></i></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('admin/jadwal_piket/update') ?>" method="post">
          <input type="hidden" name="id_jadwal" id="edit-id_jadwal">
          <div class="form-group">
            <label for="edit-nama_siswa">Nama Siswa</label>
            <select id="edit_nama_siswa" name="nama_siswa[]" class="form-control" multiple required>
                        <?php foreach ($anggota as $a): ?>
                            <option value="<?= $a->nama_lengkap; ?>"><?= $a->nama_lengkap; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div id="edit_selectedUsers" class="badge-container"></div>
          </div>
          <button type="submit" class="btn" style="background-color: #547792; color: #FFF1D5;"
>Update</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script> -->

<script>
$(document).ready(function() {
  console.log($.fn.select2);

    
    // $("#edit_nama_siswa").select2();
    // Inisialisasi Select2
    // $('#modalSelectUser, #edit_nama_siswa').select2({
    //     dropdownParent: $('#addModal, #editModal'),
    //     placeholder: "Pilih nama siswa...",
    //     allowClear: true
    // });

    // // Tampilkan nama siswa yang dipilih sebagai badge di modal Tambah
    // $('#modalSelectUser').on('change', function() {
    //     let selected = $(this).val();
    //     let container = $('#selectedUsers');
    //     container.html('');
    //     if (selected) {
    //         selected.forEach(name => {
    //             container.append('<span class="badge bg-primary">' + name + '</span>');
    //         });
    //     }
    // });

    // // Tampilkan nama siswa yang dipilih sebagai badge di modal Edit
    // $('#edit_nama_siswa').on('change', function() {
    //     let selected = $(this).val();
    //     let container = $('#edit_selectedUsers');
    //     container.html('');
    //     if (selected) {
    //         selected.forEach(name => {
    //             container.append('<span class="badge bg-warning text-dark">' + name + '</span>');
    //         });
    //     }
    // });

    

    // Isi data di modal Edit saat tombol Edit diklik
    $('.btn-edit').on('click', function() {
        let id = $(this).data('id');
        let hari = $(this).data('hari');
        let nama_siswa = $(this).data('nama').split("\n");

        $('#edit_id_jadwal').val(id);
        $('#edit_hari').val(hari);
        $('#edit_nama_siswa').val(nama_siswa).trigger('change');

        // Tampilkan badge di modal Edit
        let container = $('#edit_selectedUsers');
        container.html('');
        nama_siswa.forEach(name => {
            container.append('<span class="badge bg-warning text-dark">' + name + '</span>');
        });
    });
});
</script>

<?php
$this->load->view('templates_admin/footer');
?>