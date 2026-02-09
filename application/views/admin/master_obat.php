<div class="container-fluid">
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <h3>Master Obat</h3>

      <?php if (!empty($obat)) : ?>
        <?php foreach ($obat as $item): ?>
          <?php
          $today     = new DateTime();
          $exp       = new DateTime($item->tanggal_kadaluarsa);
          $interval  = $today->diff($exp)->days;
          $isExpSoon = $exp >= $today && $interval <= 30;
          $isExpired = $exp < $today;
          $isLowStock = $item->stok < 5;
          ?>

          <?php if ($isExpSoon): ?>
            <div class="alert alert-warning" role="alert">
              <h4 class="alert-heading">Ada obat yang akan kadaluarsa!</h4>
              <p><a href="javascript:void(0);" class="alert-link scroll-to-obat" data-nama="<?= $item->nama_obat ?>"><?= $item->nama_obat ?></a> akan kadaluarsa dalam <strong><?= $interval ?> hari</strong></p>
              <hr>
              <p class="mb-0">Kadaluarsa pada <strong><?= date('d M Y', strtotime($item->tanggal_kadaluarsa)) ?></strong></p>
            </div>
          <?php endif; ?>

          <?php if ($isExpired): ?>
            <div class="alert alert-danger" role="alert">
              <h4 class="alert-heading">Obat kadaluarsa!</h4>
              <p><a href="javascript:void(0);" class="alert-link scroll-to-obat" data-nama="<?= $item->nama_obat ?>"><?= $item->nama_obat ?></a> telah kadaluarsa</p>
              <hr>
              <p class="mb-0">Kadaluarsa pada <strong><?= date('d M Y', strtotime($item->tanggal_kadaluarsa)) ?></strong></p>
            </div>
          <?php endif; ?>

          <?php if ($isLowStock): ?>
            <div class="alert alert-info" role="alert">
              <h4 class="alert-heading">Stok Menipis!</h4>
              <p><a href="javascript:void(0);" class="alert-link scroll-to-obat" data-nama="<?= $item->nama_obat ?>"><?= $item->nama_obat ?></a> hanya tersisa <strong><?= $item->stok ?></strong> di stok!</p>
              <hr>
              <p class="mb-0">Segera lakukan pengadaan ulang jika dibutuhkan.</p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>




        <div class="d-flex justify-content">
          <button class="btn btn-sm mb-3" style="background-color: #547792; color: white;"
            data-toggle="modal" data-target="#tambah_barang">
            <i class="fas fa-plus fa-sm"></i> Tambah Obat
          </button>
        </div>
    </div>
  </div>
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <table id="tabel_obat" class="table table-bordered table-striped table-hover">
        <thead class="thead-light text-center">
          <tr>
            <th>NO</th>
            <th>NAMA OBAT</th>
            <th>FUNGSI</th>
            <th>STOK</th>
            <th>TGL MASUK</th>
            <th>TGL KADALUARSA</th>
            <th>AKSI</th>
          </tr>
        </thead>
        <tbody id="iTbObat">

        </tbody>


      </table>
    <?php else : ?>
      <div class="alert alert-dark" role="alert">
        Belum ada obat yang terdaftar.
      </div>
    <?php endif; ?>
    </div>
  </div>
</div>


<div class="modal fade" id="tambah_barang" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #547792; color: white;">
        <h5 class="modal-title">FORM INPUT OBAT</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo base_url() . 'admin/obat/tambah_aksi'; ?>" method="post" enctype="multipart/form-data">

          <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" class="form-control">
          </div>

          <div class="form-group">
            <label>Fungsi</label>
            <textarea name="fungsi" rows="3" cols="52" class="form-control"></textarea>
          </div>

          <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control">
          </div>

          <div class="form-group">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control">
          </div>

          <div class="form-group">
            <label>Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" class="form-control">
          </div>

          <div class="form-group">
            <label>Foto Obat</label>
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.gif" required>
          </div>


          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            <button type="submit" class="btn" style="background-color: #547792; color: white;">Simpan</button>
          </div>

      </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="modalEditObat" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header text-white" style="background-color: #547792; color: white;">
        <h5 class="modal-title">EDIT OBAT</h5>
        <button type="button" class="btn-close" data-dismiss="modal" id="iBTN_CLOSE_MODAL"></button>
      </div>
      <div class="modal-body">
        <form id="formEditObat" enctype="multipart/form-data">
          <input type="hidden" id="id" name="id">

          <div class="mb-3">
            <label>Nama Obat:</label>
            <input type="text" id="nama_obat" name="nama_obat" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Fungsi:</label>
            <textarea id="fungsi" name="fungsi" class="form-control" required></textarea>
          </div>
          <div class="mb-3">
            <label>Stok:</label>
            <input type="number" id="stok" name="stok" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Tanggal Masuk:</label>
            <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Tanggal Kadaluarsa:</label>
            <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Gambar Saat Ini:</label><br>
            <img id="preview_gambar" src="" width="100" class="mb-2"><br>
            <label>Upload Gambar Baru:</label>
            <input type="file" name="gambar" class="form-control">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="button" class="btn" style="background-color: #547792; color: white;"
              onclick="f_simpan_edit()">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
  .highlighted {
    background-color: rgba(84, 119, 146, 0.67) !important;
    transition: background-color 0.3s ease;
  }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<?php if ($this->session->flashdata('sukses')): ?>
  <script>
    Swal.fire({
      title: 'Berhasil!',
      text: '<?= $this->session->flashdata("sukses") ?>',
      icon: 'success',
      confirmButtonText: 'Oke'
    });
  </script>
<?php elseif ($this->session->flashdata('gagal')): ?>
  <script>
    Swal.fire({
      title: 'Gagal!',
      text: '<?= $this->session->flashdata("gagal") ?>',
      icon: 'error',
      confirmButtonText: 'Tutup'
    });
  </script>
<?php endif; ?>

<script type="text/javascript">
  $(document).ready(function() {
    console.log('test');
    f_get_data();


    $(document).ready(function() {
      $('a[href^="#obat-"]').on('click', function(e) {
        e.preventDefault();

        var target = $($(this).attr('href'));

        if (target.length) {
          $('html, body').animate({
            scrollTop: target.offset().top - 100
          }, 600);

          // Hapus highlight dari baris lain (opsional)
          $('tr').find('td').removeClass('highlighted');

          // Tambahkan highlight ke semua <td> dalam <tr>
          target.find('td').addClass('highlighted');

          // Hilangkan highlight setelah 2 detik
          setTimeout(function() {
            target.find('td').removeClass('highlighted');
          }, 2000);
        }
      });
    });




    $("#iFormUpload").on('submit', function(e) {
      e.preventDefault();
      var formData = new FormData(this);
      formData.append('id', $("#id").val());

      console.log($("#id").val())
      $.ajax({
        type: 'POST',
        url: "<?php echo base_url(); ?>/admin/obat/importfoto1_c",
        // data: new FormData(this),
        data: formData,
        dataType: 'json',
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {},
        success: function(response) {
          console.log(response);
          // fMessage('Informasi',
          // 'Proses ...' + response['result'] + ' file : ' +
          // response['file']['file_name']
          // );
          // //location.reload();

          $("#iImagesFoto1").attr("src", "<?php echo base_url() . 'folder-support/db_pmr/obat/'; ?>" + $("#id").val() + '.jpg?' + new Date().getTime());
        }
      });
    });

  });

  function f_delete_obat(id) {
    Swal.fire({
      title: 'Yakin ingin menghapus?',
      text: "Data obat yang dihapus tidak bisa dikembalikan.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          type: 'POST',
          url: '<?php echo base_url("admin/obat/delete_obat_c") ?>',
          data: {
            id: id
          },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success') {
              Swal.fire({
                title: 'Berhasil!',
                text: response.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
              });
              f_get_data(); // Refresh data
            } else {
              Swal.fire({
                title: 'Gagal!',
                text: response.message,
                icon: 'error',
                confirmButtonText: 'Tutup'
              });
            }
          },
          error: function(xhr, status, error) {
            Swal.fire({
              title: 'Gagal!',
              text: 'Terjadi kesalahan saat menghapus data.',
              icon: 'error',
              confirmButtonText: 'Tutup'
            });
          }
        });
      }
    });
  }

  function f_simpan_edit1(id) {

    var id = $('#id').val();
    console.log(id)

    var nama_obat = $("#nama_obat").val()

    var fungsi = $("#fungsi").val()

    var stok = $("#stok").val()

    var tanggal_kadaluarsa = $("#tanggal_masuk").val()

    var tanggal_kadaluarsa = $("#tanggal_kadaluarsa").val()

    $.ajax({
      url: '<?= base_url("admin/obat/edit_obat_c") ?>', // ganti sesuai endpoint update
      type: 'POST',
      data: {
        id,
        nama_obat,
        fungsi,
        stok,
        tanggal_masuk,
        tanggal_kadaluarsa
      },
      // processData: false, // penting untuk FormData
      // contentType: false,
      dataType: 'json',
      beforeSend: function() {
        // opsional: loading indicator
      },
      success: function(response) {
        console.log(response);

        if (response > 0) {
          $("#modalEditObat").modal("hide");

          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Obat berhasil diperbarui.',
            timer: 2000,
            showConfirmButton: false
          }).then(() => {
            f_get_data(); // reload tabel setelah alert
          });

          setTimeout(function() {
            $("#modalEditObat").modal("hide");
            f_get_data(); // reload tabel
          }, 2000); // setelah alert selesai baru tutup modal


        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memperbarui obat.',
          });
        }
      },
    });
  }

  // function f_get_data() {
  //   $.ajax({
  //     type: 'POST',
  //     url: '<?php echo base_url("admin/obat/get_data_c") ?>',
  //     data: {},
  //     dataType: 'json',
  //     success: function(response) {
  //       console.log(response);
  //       if (response.length > 0) {

  //         var eTable = ``;
  //         var mNo = 1

  //         for (var i in response) {

  //           eTable +=
  //             `<tr id="obat-` + response[i].id + `" style="cursor: pointer;">
  //               <td class="text-center">` + mNo + `</td>
  //               <td class="text-center">` + response[i].nama_obat + `</td>
  //               <td>` + response[i].fungsi + `</td>
  //               <td class="text-center">` + response[i].stok + `</td>
  //               <td class="text-center">` + response[i].tanggal_masuk + `</td>
  //               <td class="text-center">` + response[i].tanggal_kadaluarsa + `</td>
  //               <td class="text-center">
  //                 <button class="btn btn-sm" style="background-color: #FFCF50;" onclick="f_get_data_edit(` + response[i].id + `)">Edit</button>
  //                 <button class="btn btn-sm" style="background-color: #D84040; color: white;" onclick="f_delete_obat(` + response[i].id + `)">Hapus</button>
  //               </td>
  //             </tr> `

  //           mNo++;
  //         }

  //       }

  //       $("#iTbObat").empty().html(eTable);


  //     }
  //   });
  // }

  function f_get_data() {

    $("#tabel_obat").DataTable({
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
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
      "ajax": {
        "url": "<?php echo base_url('admin/obat/get_data_c'); ?>",
        "type": "POST"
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
      "columns": [{
          "data": null,
          "class": "text-center",
          "render": function(data, type, row, meta) {
            return meta.row + meta.settings._iDisplayStart + 1;
          }
        },
        {
          "data": "nama_obat",
          "class": "text-center"
        },
        {
          "data": "fungsi"
        },
        {
          "data": "stok",
          "class": "text-center"
        },
        {
          "data": "tanggal_masuk",
          "class": "text-center"
        },
        {
          "data": "tanggal_kadaluarsa",
          "class": "text-center"
        },
        {
          "data": null,
          "class": "text-center",
          "orderable": false,
          "render": function(data, type, row) {
            var btnEdit = `<button class="btn btn-sm" style="background-color: #FFCF50;" onclick="f_get_data_edit(${row.id})"><i class="fas fa-edit text-white"></i></button>`;
            var btnDelete = `<button class="btn btn-sm" style="background-color: #D84040; color: white;" onclick="f_delete_obat(${row.id})"><i class="fas fa-trash"></i></button>`;
            return `<div class="d-flex justify-content-center gap-1">${btnEdit}${btnDelete}</div>`;
          }

        }
      ],
      "order": [
        [1, 'asc']
      ]
    });
  }


  function f_open_edit(id) {
    $("#id").val();

    $("#modalEditObat").modal("show");
  }

  function f_get_data_edit(id) {
    $.ajax({
      type: 'POST',
      url: '<?= base_url("admin/obat/f_get_data_edit_c") ?>',
      data: {
        id
      },
      dataType: 'json',
      success: function(response) {
        var o = response[0];
        $('#id').val(o.id);
        $('#nama_obat').val(o.nama_obat);
        $('#fungsi').val(o.fungsi);
        $('#stok').val(o.stok);
        $('#tanggal_masuk').val(o.tanggal_masuk);
        $('#tanggal_kadaluarsa').val(o.tanggal_kadaluarsa);
        if (o.gambar) {
          $('#preview_gambar').attr('src', '<?= base_url("uploads/") ?>' + o.gambar);
        } else {
          $('#preview_gambar').attr('src', '');
        }
        $('#modalEditObat').modal('show');
      }
    });
  }

  function f_simpan_edit() {
    var form = $('#formEditObat')[0];
    var formData = new FormData(form);

    $.ajax({
      type: 'POST',
      url: '<?= base_url("admin/obat/edit_obat_c") ?>',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',
      success: function(response) {
        console.log(response);

        if (response > 0) {
          $("#modalEditObat").modal("hide");

          // setTimeout(function() {
          //   $("#modalEditObat").modal("hide");
          //   f_get_data(); // reload tabel
          // }, 2000); // setelah alert selesai baru tutup modal

          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data obat berhasil diperbarui.'
          })

          f_get_data();



        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memperbarui obat.',
          });
        }
      },
    });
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

<script>
$(document).on('click', '.scroll-to-obat', function () {
  const targetNama = $(this).data('nama').toLowerCase();
  const table = $('#tabel_obat').DataTable();

  // Filter berdasarkan nama_obat
  table.search(targetNama).draw();

  // Tunggu data ditampilkan, lalu scroll ke baris pertama
  setTimeout(function () {
    const rowNode = $('#tabel_obat tbody tr:eq(0)');
    if (rowNode.length) {
      $('html, body').animate({
        scrollTop: rowNode.offset().top - 100
      }, 600);

      // Efek highlight
      rowNode.addClass('table-warning');
      setTimeout(() => rowNode.removeClass('table-warning'), 2000);
    }
  }, 600);
});
</script>
