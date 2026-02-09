<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
  /* Umum: Semua tombol pagination */
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    background-color: #547792 !important;
    color: #fff !important;
    border: none !important;
    border-radius: 4px;
    margin: 0 2px;
    padding: 6px 12px;
    font-weight: 500;
  }

  /* Hover effect */
  .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background-color: #415d70 !important;
    color: #fff !important;
  }

  /* Aktif (halaman sekarang) */
  .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #2f4c63 !important;
    color: #fff !important;
  }

  /* Khusus "Sebelumnya" dan "Berikutnya" */
  .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
  .dataTables_wrapper .dataTables_paginate .paginate_button.next {
    background-color: #547792 !important;
    color: #fff !important;
  }

  /* Hover untuk "Sebelumnya" dan "Berikutnya" */
  .dataTables_wrapper .dataTables_paginate .paginate_button.previous:hover,
  .dataTables_wrapper .dataTables_paginate .paginate_button.next:hover {
    background-color: #415d70 !important;
    color: #fff !important;
  }
</style>
<div class="container-fluid">
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <h3 class="mb-4">Daftar Pengguna</h3>
      <div class="mb-3">
        <strong>Total Pengguna:</strong> <?= $total_pengguna ?><br>
        <strong>Admin:</strong> <?= $total_admin ?><br>
        <strong>Siswa:</strong> <?= $total_siswa ?><br> <br>

        <button class="btn btn-sm" style="background-color:#547792; color:white;" data-toggle="modal" data-target="#modalTambahAdmin">
          <i class="fas fa-plus fa-sm"></i> Tambah Admin
        </button>
      </div>
    </div>
  </div>
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <table id="tabelPengguna" class="table table-bordered table-hover table-striped">
        <thead class="thead-light">
          <tr class="text-center">
            <th>NO</th>
            <th>EMAIL</th>
            <th>NAMA</th>
            <th>JURUSAN</th>
            <th>ANGKATAN</th>
            <th>ROLE</th>
            <th>AKSI</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="modalTambahAdmin" tabindex="-1" role="dialog" aria-labelledby="modalTambahAdminLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <form action="<?= base_url('admin/profil/tambah_admin') ?>" method="post">
        <div class="modal-content">
          <div class="modal-header" style="background-color: #547792; color:white">
            <h5 class="modal-title">TAMBAH ADMIN</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-info">
              Password akun ini akan disetel default: <strong>pmrnesaba</strong><br>
              Admin bisa mengganti password-nya setelah login.
            </div>
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn" style="background-color: #547792; color:white">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit -->
  <div class="modal fade" id="modalEditPengguna" tabindex="-1">
    <div class="modal-dialog">
      <form action="<?= base_url('pengguna/update') ?>" method="post">
        <div class="modal-content">
          <div class="modal-header" style="background-color: #547792; color:white">
            <h5 class="modal-title">EDIT PENGGUNA</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id" id="edit_id">
            <div class="mb-3">
              <label>Email</label>
              <input type="email" class="form-control" name="email" id="edit_email" required>
            </div>
            <div class="mb-3">
              <label>Nama</label>
              <input type="text" class="form-control" name="nama" id="edit_nama" required>
            </div>
            <div class="mb-3">
              <label>Angkatan</label>
              <select class="form-control" name="angkatan" id="edit_angkatan">
                <?php foreach ($list_angkatan as $a): ?>
                  <option value="<?= $a->angkatan ?>"><?= $a->angkatan ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label>Jurusan</label>
              <select class="form-control" name="jurusan" id="edit_jurusan">
                <?php foreach ($list_jurusan as $j): ?>
                  <option value="<?= $j->jurusan ?>"><?= $j->jurusan ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label>Role</label>
              <select class="form-select" name="role_id" id="edit_role">
                <option value="1">Admin</option>
                <option value="2">Siswa</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn" style="background-color: #547792; color:white">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- SweetAlert & DataTables JS -->
  <script>
    $(document).ready(function() {
      $('#tabelPengguna').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "<?= base_url('pengguna/get_data') ?>",
          "type": "POST"
        },
        "order": [
          [5, 'asc']
        ], // role_id di kolom ke-6 (indeks 5)

        "language": {
          lengthMenu: "Tampilkan _MENU_ data per halaman",
          zeroRecords: "Data tidak ditemukan",
          info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data tersedia",
          infoFiltered: "(difilter dari _MAX_ total data)",
          search: "Cari:",
          paginate: {
            first: "Pertama",
            last: "Terakhir",
            next: "Berikutnya",
            previous: "Sebelumnya"
          }
        },
        "columns": [{
            "data": null,
            "class": "text-center",
            "render": function(data, type, row, meta) {
              return meta.row + meta.settings._iDisplayStart + 1;
            }
          },
          {
            "data": "email",
            "class": "text-center"
          },
          {
            "data": "nama",
            "class": "text-center"
          },
          {
            "data": "jurusan",
            "class": "text-center"
          },
          {
            "data": "angkatan",
            "class": "text-center"
          },
          {
            "data": "role_id",
            "class": "text-center",
            "render": function(data) {
              return data == 1 ? 'Admin' : 'Siswa';
            }
          },
          {
            "data": null,
            "orderable": false,
            "class": "text-center",
            "render": function(data, type, row) {
              return `
              <button class="btn btn-sm btn-warning" onclick="editUser(${row.id})"><i class="fas fa-edit text-white"></i></button>
              <button class="btn btn-sm btn-danger" onclick="hapusUser(${row.id})"><i class="fas fa-trash"></i>
</button>
            `;
            }
          }
        ]
      });
    });

    function editUser(id) {
      // ajax ambil data user berdasarkan id...
      $.ajax({
        url: '<?= base_url("pengguna/get_user_by_id/") ?>' + id,
        type: 'GET',
        dataType: 'json',
        success: function(user) {
          $('#edit_nama').val(user.nama);
          $('#edit_email').val(user.email);
          $('#edit_jurusan').val(user.jurusan); // auto select jurusan
          $('#edit_angkatan').val(user.angkatan); // auto select angkatan
          $('#edit_id').val(user.id);
          $('#modalEditUser').modal('show');
        }
      });
    }


    function editUser(id) {
      $.ajax({
        url: '<?= base_url("pengguna/get_by_id") ?>',
        type: 'POST',
        data: {
          id: id
        },
        dataType: 'json',
        success: function(data) {
          if (data) {
            $('#edit_id').val(data.id);
            $('#edit_email').val(data.email);
            $('#edit_nama').val(data.nama);
            $('#edit_jurusan').val(data.jurusan);
            $('#edit_angkatan').val(data.angkatan);
            $('#edit_role').val(data.role_id);
            $('#modalEditPengguna').modal('show');
          } else {
            Swal.fire("Gagal", "Data tidak ditemukan", "error");
          }
        },
        error: function() {
          Swal.fire("Kesalahan", "Gagal mengambil data", "error");
        }
      });
    }

    function hapusUser(id) {
      Swal.fire({
        title: 'Yakin ingin menghapus pengguna ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = '<?= base_url('pengguna/hapus/') ?>' + id;
        }
      });
    }
  </script>

  <?php if ($this->session->flashdata('swal')): ?>
    <script>
      Swal.fire({
        icon: '<?= $this->session->flashdata("swal")["type"] ?>',
        title: '<?= $this->session->flashdata("swal")["title"] ?>',
        text: '<?= $this->session->flashdata("swal")["text"] ?>'
      });
    </script>
  <?php endif; ?>
  <?php if ($this->session->flashdata('status') == 'berhasil_tambah_admin'): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Akun admin berhasil ditambahkan.',
        confirmButtonColor: '#9FB3DF'
      });
    </script>
  <?php elseif ($this->session->flashdata('status') == 'username_terpakai'): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Username sudah digunakan.',
        confirmButtonColor: '#9FB3DF'
      });
    </script>
  <?php endif; ?>