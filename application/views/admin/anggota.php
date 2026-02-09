<!-- Container untuk Data Anggota -->
<div class="container-fluid">
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <h3>Data Anggota</h3>
      <!-- Notifikasi -->
      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
      <?php endif; ?>

      <!-- Dropdown Pilih Angkatan -->
      <div class="mb-3">
        <label class="fw-bold">Pilih Angkatan:</label>
        <select name="angkatan" id="pilihAngkatan" class="form-select">
          <option value="">Semua</option>
          <?php foreach ($angkatan as $row): ?>
            <option value="<?= $row['angkatan']; ?>" <?= (isset($_GET['angkatan']) && $_GET['angkatan'] == $row['angkatan']) ? 'selected' : ''; ?>>
              <?= $row['angkatan']; ?>
            </option>
          <?php endforeach; ?>
          <option value="tambah_angkatan">Tambah Angkatan</option>
        </select>
        <hr>
        <!-- <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari anggota"> -->
      </div>

      <!-- Tombol Tambah Anggota -->
      <button style="background-color: #547792; color: white;" class="btn btn-sm" onclick="f_open_tambah()"> <i class="fas fa-plus fa-sm"></i> Tambah Anggota</button>
      <?php if ($this->input->get('angkatan')): ?>
        <a href="<?= site_url('admin/Anggota/hapus_angkatan/' . $this->input->get('angkatan')) ?>"
          class="btn btn-sm btn-danger"
          onclick="return confirm('Yakin ingin menghapus angkatan <?= $this->input->get('angkatan') ?>?')">
          Hapus Angkatan
        </a>
      <?php endif; ?>
    </div>
  </div>


  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <?php if (!empty($anggota)) : ?>
        <!-- Tabel Anggota -->
        <div class="mt-3">
          <table id="tabelAnggota" class="table table-bordered table-striped table-hover">
            <thead class="thead-light">
              <tr style="background-color: #79bfe8;">
                <th class="text-center">NO</th>
                <th class="text-center">NAMA</th>
                <th class="text-center">JURUSAN</th>
                <th class="text-center">ANGKATAN</th>
                <th class="text-center">AKSI</th>
              </tr>
            </thead>
            <tbody id="iTbAnggota">

            </tbody>


          </table>
        </div>
      <?php else : ?>
        <div class="alert alert-dark" role="alert">
          Belum ada data anggota.
        </div>
      <?php endif; ?>

      <!-- Modal Tambah Anggota -->
      <div class="modal fade" id="modalTambahAnggota" tabindex="-1" aria-labelledby="modalTambahAnggotaLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div style="background-color: #547792; color: white;" class="modal-header text-white">
              <h5 class="modal-title">TAMBAH ANGGOTA BARU</h5>
              <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="<?= base_url('admin/anggota/tambah_anggota') ?>" method="post">
                <div class="mb-3">
                  <label>Nama Lengkap:</label>
                  <input type="text" name="nama_lengkap" class="form-control" required>
                </div>


                <div class="mb-3">
                  <label>Jurusan:</label>
                  <select name="jurusan" class="form-select" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php if (isset($jurusan) && is_array($jurusan)): ?>
                      <?php foreach ($jurusan as $j): ?>
                        <option value="<?= $j; ?>"><?= $j; ?></option>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <option value="">Data jurusan tidak ditemukan</option>
                    <?php endif; ?>
                  </select>
                </div>
                <div class="mb-3">
                  <label>Angkatan:</label>
                  <select name="angkatan" class="form-select" required>
                    <option value="">-- Pilih Angkatan --</option>
                    <?php foreach ($angkatan as $row): ?>
                      <option value="<?= $row['angkatan']; ?>"><?= $row['angkatan']; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                  <button type="submit" class="btn " style="background-color: #547792; color: white;">Tambah</button>

                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="modal fade" id="modalEditAnggota" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div style="background-color: #547792; color: white;" class="modal-header text-white">
          <h5 class="modal-title">EDIT ANGGOTA</h5>
          <button type="button" class="btn-close" data-dismiss="modal" id="iBTN_CLOSE_MODAL"></button>
        </div>
        <div class="modal-body">

          <input type="hidden" id="id_anggota">


          <div class="mb-3">
            <label>Nama Lengkap :</label>
            <input type="text" name="nama_lengkap" class="form-control" id="nama_lengkap" required>
          </div>

          <div class="mb-3">
            <label>Jurusan :</label>
            <select name="jurusan" class="form-select" id="jurusan" required></select>
          </div>


          <div class="mb-3">
            <label>Angkatan :</label>
            <select class="form-control" id="angkatan" name="angkatan"></select>
          </div>

          <div class="mb-3">
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn" style="background-color: #547792; color: white;" onclick="f_simpan_edit()">Simpan</button>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>




</div>



<!-- Modal Tambah Angkatan -->
<div class="modal fade" id="modalTambahAngkatan" tabindex="-1" aria-labelledby="modalTambahAngkatanLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div style="background-color: #547792; color: white;" class="modal-header text-white">
        <h5 class="modal-title">TAMBAH ANGKATAN BARU</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formTambahAngkatan" enctype="multipart/form-data">
          <div class="mb-3">
            <label>Tahun Angkatan:</label>
            <input type="text" name="tahun_angkatan" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Upload File Excel:</label>
            <input type="file" name="file_excel" class="form-control" accept=".xls, .xlsx" required>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn" style="background-color: #9FB3DF; color: white;">Tambah</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
  $(document).ready(function() {

    console.log("Test!");

    // Event Listener untuk dropdown Pilih Angkatan
    document.getElementById("pilihAngkatan").addEventListener("change", function() {
      let selectedValue = this.value;
      if (selectedValue === "tambah_angkatan") {
        let modal = new bootstrap.Modal(document.getElementById("modalTambahAngkatan"));
        modal.show();
        this.value = ""; // Reset dropdown agar tidak terpilih lagi
      } else {
        window.location.href = "<?= base_url('admin/anggota') ?>?angkatan=" + encodeURIComponent(selectedValue);
      }
    });

    f_get_data();
    f_get_data_selector();

  });

  const urlParams = new URLSearchParams(window.location.search);
  const status = urlParams.get('status');

  if (status === 'success') {
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'Anggota berhasil ditambahkan.',
      confirmButtonColor: '#547792'
    });
  } else if (status === 'error') {
    Swal.fire({
      icon: 'error',
      title: 'Gagal!',
      text: 'Gagal menambahkan anggota.',
      confirmButtonColor: '#d33'
    });
  }

  // Hapus parameter status dari URL setelah alert
  if (status) {
    window.history.replaceState({}, document.title, window.location.pathname);
  }

  function f_open_modal() {
    $("#iModalX").modal("show")
  }

  $('#formTambahAngkatan').on('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
      url: '<?= base_url("admin/anggota/tambah_angkatan") ?>',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function(response) {
        if (response.status === 'success') {
          $('#modalTambahAngkatan').modal('hide');
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: response.message,
            confirmButtonColor: '#547792'
          }).then(() => location.reload());
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: response.message,
            confirmButtonColor: '#d33'
          });
        }
      },
      error: function() {
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: 'Terjadi kesalahan saat mengirim data.',
          confirmButtonColor: '#d33'
        });
      }
    });
  });

  function f_get_data_selector() {
    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/anggota/f_get_data_selector_c") ?>',
      data: {},
      dataType: 'json',
      success: function(response) {
        console.log(response)



        if (response.JURUSAN.length > 0) {
          $('#jurusan').each(function() {
            for (var i in response.JURUSAN) {
              $(this).append('<option value="' + response.JURUSAN[i]['jurusan'] + '">' + response.JURUSAN[i]['jurusan'] + '</option>');
            }
          })
        }


        if (response.ANGKATAN.length > 0) {
          $('#angkatan').each(function() {
            for (var i in response.ANGKATAN) {
              $(this).append('<option value="' + response.ANGKATAN[i]['angkatan'] + '">' + response.ANGKATAN[i]['angkatan'] + '</option>');
            }
          })
        }


      }
    });
  }

  function f_simpan_edit() {


    var id = $("#id_anggota").val();
    console.log(id)

    var nama_lengkap = $("#nama_lengkap").val()

    var jurusan = $("#jurusan").val()

    var angkatan = $("#angkatan").val()


    console.log(id + " - " + nama_lengkap + " - " + jurusan + " - " + angkatan)

    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/anggota/edit_agt_c") ?>',
      data: {
        id_anggota: id,
        nama_lengkap,
        jurusan,
        angkatan
      },
      dataType: 'json',
      success: function(response) {
        console.log(response);

        if (response > 0) {
          // $("#modalEditAnggota" + id).modal("hide") ;
          $("#iBTN_CLOSE_MODAL").trigger("click");
          Swal.fire({
            title: "Sukses!",
            text: "Data berhasil di edit",
            icon: "success"
          });
        }

        f_get_data();

      }
    });
  }

  function f_get_data() {


    var angkatan = $('#pilihAngkatan').val();



    $("#tabelAnggota").DataTable({
      "destroy": true,
      "processing": true,
      "serverSide": true,
      "ordering": true,
      "paging": true,
      "info": true,
      "responsive": true,
      "searching": true,
      "fixedHeader": {
        "header": false,
        "footer": false,
      },
      "lengthChange": true,
      "autoWidth": true,
      "paging": true,
      "info": true,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
      "ajax": {
        "url": "<?php echo base_url('admin/anggota/get_data_c'); ?>",
        "type": "POST",
        "data": function(x) {
          x.angkatan = angkatan
        },
      },
      "deferRender": true,
      "aLengthMenu": [
        [10, 25, 50],
        [10, 25, 50]
      ],
      "language": {
        "processing": "Sedang memproses...",
        "lengthMenu": "Tampilkan _MENU_ data",
        "zeroRecords": "Tidak ditemukan data yang sesuai",
        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
        "infoFiltered": "(disaring dari _MAX_ data keseluruhan)",
        "search": "Cari:",
        "paginate": {
          "first": "Pertama",
          "previous": "Sebelumnya",
          "next": "Berikutnya",
          "last": "Terakhir"
        },
        "aria": {
          "sortAscending": ": aktifkan untuk mengurutkan kolom naik",
          "sortDescending": ": aktifkan untuk mengurutkan kolom turun"
        },
        "emptyTable": "Tidak ada data di tabel"
      },
      "columns": [

        {
          "data": null,
          "class": "text-center",
          render: function(data, type, row, meta) {
            return meta.row + meta.settings._iDisplayStart + 1;
          }
        },
        {
          "data": "nama_lengkap"
        },
        {
          "data": "jurusan"
        },
        {
          "data": "angkatan",
          "class": "text-center"
        },
        {
          "data": null,
          "sClass": "text-center",
          "orderable": false,
          "render": function(data, type, row) {

            var BTN_EDIT = `<button class="btn btn-sm btn-warning" onclick="f_get_data_edit(` + row.id_anggota + `)"><i class="fas fa-edit text-white"></i></button>`;
            var BTN_DELETE = `<button class="btn btn-sm btn-danger" onclick="f_hapus_anggota(` + row.id_anggota + `)"><i class="fas fa-trash"></i></button>`;

            return BTN_EDIT + ' ' + BTN_DELETE;
          }
        },
      ],
      "order": [
        [1, 'asc']
      ]
    });
  }

  // function f_get_data() {

  //   var angkatan = $('#pilihAngkatan').val();

  //   $.ajax({
  //     type: 'POST',
  //     url: '<?php echo base_url("admin/anggota/get_data_c") ?>',
  //     data: {
  //       angkatan: angkatan
  //     },
  //     dataType: 'json',
  //     success: function(response) {
  //       console.log(response);

  //       if (response.length > 0) {
  //         var eTable = ``;
  //         var mNo = 1

  //         for (var i in response) {

  //           eTable +=
  //             `<tr style="cursor: pointer;">
  //                           <td class="text-center">` + mNo + `</td>
  //                           <td>` + response[i].nama_lengkap + `</td>
  //                           <td class="text-center">` + response[i].jurusan + `</td>
  //                           <td class="text-center">` + response[i].angkatan + `</td>
  //                           <td class="text-center">
  //                             <button style="background-color: #FFCF50;" class="btn btn-sm" onclick="f_get_data_edit(` + response[i].id_anggota + `)">Edit</button>
  //                            <a class="btn btn-sm" style="background-color: #D84040; color: white;"  onclick="f_hapus_anggota(` + response[i].id_anggota + `)">Hapus</a>
  //                          </td>
  //                   </tr>   `;


  //           mNo++;
  //         }

  //       }

  //       $("#iTbAnggota").html(eTable);

  //       if ($.fn.DataTable.isDataTable('#tabelAnggota')) {
  //         $('#tabelAnggota').DataTable().destroy();
  //       }

  //       $('#tabelAnggota').DataTable({
  //         responsive: true,
  //         autoWidth: false,
  //         language: {
  //           lengthMenu: "Tampilkan _MENU_ data per halaman",
  //           zeroRecords: "Data tidak ditemukan",
  //           info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
  //           infoEmpty: "Tidak ada data tersedia",
  //           infoFiltered: "(difilter dari _MAX_ total data)",
  //           search: "Cari:",
  //           paginate: {
  //             first: "Pertama",
  //             last: "Terakhir",
  //             next: "Selanjutnya",
  //             previous: "Sebelumnya"
  //           }
  //         },
  //         columnDefs: [{
  //           targets: '_all',
  //           className: 'text-center'
  //         }]
  //       });


  //     }
  //   });
  // }

  function f_get_data_edit(id_anggota) {
    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/anggota/f_get_data_edit_c") ?>',
      data: {
        id_anggota
      },
      dataType: 'json',
      success: function(response) {
        console.log(response);

        $("#id_anggota").val(response[0].id_anggota);
        $("#nama_lengkap").val(response[0].nama_lengkap);
        $("#jurusan").val(response[0].jurusan);
        $("#angkatan").val(response[0].angkatan);


        $("#modalEditAnggota").modal("show")
      }
    });
  }

  // function f_hapus_anggota(id_anggota) {
  //   console.log(id_anggota);
  //   // var id_jadwal = $("#iID_JADWAL").val() ;
  //   Swal.fire({
  //     title: 'Apakah kamu yakin?',
  //     text: "Nama akan dihapus dari daftar ini.",
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonColor: '#3085d6',
  //     cancelButtonColor: '#d33',
  //     confirmButtonText: 'Ya, Hapus!'
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       $.ajax({
  //         type: 'POST',
  //         url: '<?php echo base_url("admin/anggota/f_hapus_anggota_c") ?>',
  //         data: { id_anggota: id_anggota },
  //         dataType: 'json',
  //         success: function(res) {
  //           if (res > 0) {
  //             Swal.fire(
  //               'Berhasil!',
  //               res.pesan,
  //               'success'
  //             );
  //             // table.ajax.reload();
  //             f_get_data();
  //           } else {
  //             Swal.fire(
  //               'Gagal!',
  //               res.pesan,
  //               'error'
  //             );
  //           }
  //         }
  //       });
  //     }
  //   });
  // }

  function f_hapus_anggota(id_anggota) {
    Swal.fire({
      title: 'Apakah kamu yakin?',
      text: "Nama akan dihapus dari daftar ini.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          type: 'POST',
          url: '<?= base_url("admin/anggota/f_hapus_anggota_c") ?>',
          data: {
            id_anggota: id_anggota
          },
          dataType: 'json',
          success: function(res) {
            if (res > 0) {
              Swal.fire('Berhasil!', 'Data berhasil dihapus.', 'success');
              f_get_data();
            } else {
              Swal.fire('Gagal!', 'Data gagal dihapus.', 'error');
            }
          },
          error: function() {
            Swal.fire('Error!', 'Terjadi kesalahan saat menghubungi server.', 'error');
          }
        });
      }
    });
  }

  function f_open_tambah() {
    $("#modalTambahAnggota").modal("show");
  }
</script>
<style>
  /* Warna latar dan teks untuk tombol pagination */
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    background-color: #547792 !important;
    color: white !important;
    border: none !important;
    border-radius: 4px;
    margin: 2px;
    padding: 6px 12px;
  }

  /* Tombol aktif */
  .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #2c4e63 !important;
    color: white !important;
  }

  /* Hover */
  .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background-color: #435f6f !important;
    color: white !important;
  }

  /* Perbaikan khusus untuk tombol teks "Sebelumnya" dan "Selanjutnya" */
  .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
  .dataTables_wrapper .dataTables_paginate .paginate_button.next {
    color: white !important;
  }
</style>