<div class="container-fluid">
  <div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
      <h3>Daftar Program Kerja</h3>

      <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari proker">
      <div class="d-flex">
        <button class="btn btn-sm mb-3" style="background-color: #547792; color: white;"
          data-toggle="modal" data-target="#modal_tambah"><i class="fas fa-plus fa-sm"></i> Tambah Proker</button>
      </div>
    </div>
  </div>
  <?php if (!empty($proker)) : ?>
<div class="card mt-3 mb-4 shadow">
    <div class="card-body" style="background-color:rgba(255, 255, 255, 0.59);">
    <table id="tabelAnggota" class="table table-bordered table-striped table-hover text-center">
      <thead class="thead-light">
        <tr style="background-color: #79bfe8;">
          <th class="text-center">NO</th>
          <th class="text-center">NAMA KEGIATAN</th>
          <th class="text-center">TANGGAL</th>
          <th class="text-center">PELAKSANA</th>
          <th class="text-center">INDIKATOR</th>
          <th class="text-center">TEMPAT</th>
          <th class="text-center">STATUS</th>
          <th class="text-center">AKSI</th>
        </tr>
      </thead>
      <tbody id="iTbProker">

      </tbody>


    </table>
</div>
</div>
  <?php else : ?>
    <div class="alert alert-dark" role="alert">
      Belum ada program kerja untuk sekbid ini.
    </div>
  <?php endif; ?>
  <a href="<?php echo base_url('admin/sekbid1/index'); ?>" class="btn btn-secondary">
    Kembali
  </a>
</div>

<div class="modal fade" id="modal_tambah" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #547792; color: white;">
        <h5 class="modal-title">TAMBAH PROKER</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="id_sekbid" name="id_sekbid" value="<?= $id_sekbid; ?>">
        <input type="hidden" id="id_proker" name="id_proker">

        <div class="form-group">
          <label>Nama Kegiatan</label>
          <input type="text" id="nama_kegiatan" name="nama_kegiatan" class="form-control">
        </div>

        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" id="tanggal" name="tanggal" class="form-control">
        </div>

        <div class="form-group">
          <label>Pelaksana</label>
          <input type="text" id="pelaksana" name="pelaksana" class="form-control">
        </div>

        <div class="form-group">
          <label>Indikator</label>
          <input type="text" id="indikator" name="indikator" class="form-control">
        </div>

        <div class="form-group">
          <label>Tempat</label>
          <input type="text" id="tempat" name="tempat" class="form-control">
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="status" id="status" class="form-control">
            <option value="Belum Dilaksanakan" <?= isset($p->status) && $p->status == 'Belum Dilaksanakan' ? 'selected' : ''; ?>>Belum Dilaksanakan</option>
            <option value="Sudah Dilaksanakan/Selesai" <?= isset($p->status) && $p->status == 'Sudah Dilaksanakan/Selesai' ? 'selected' : ''; ?>>Sudah Dilaksanakan/Selesai</option>
            <option value="Dibatalkan" <?= isset($p->status) && $p->status == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
          </select>
        </div>



        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="button" class="btn" style="background-color: #547792; color: white;"
            onclick="f_tambah_proker()">Simpan</button>
        </div>

      </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="modal_edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #547792; color: white;">
        <h5 class="modal-title">EDIT STATUS PROKER</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- <form action="<?php echo base_url() . 'admin/proker/tambah_aksi'; ?>" method="post" enctype="multipart/form-data"> -->
        <?php foreach ($proker as $p): ?>
          <input type="hidden" name="id_proker" id="id_proker_edit" value="<?= $p->id_proker; ?>">
          <input type="hidden" id="id_sekbid_edit" name="id_sekbid" value="<?= $p->id_sekbid; ?>">
          <div class="form-group">
            <label>Nama Kegiatan</label>
            <input type="text" id="nama_kegiatan_edit" name="nama_kegiatan" class="form-control" value="<?= $p->nama_kegiatan; ?>" readonly>
          </div>

          <div class="form-group">
            <label>Tanggal</label>
            <input type="date" id="tanggal_edit" name="tanggal" class="form-control" value="<?= $p->tanggal; ?>" readonly>
          </div>

          <div class="form-group">
            <label>Pelaksana</label>
            <input type="text" id="pelaksana_edit" name="pelaksana" class="form-control" value="<?= $p->pelaksana; ?>" readonly>
          </div>

          <div class="form-group">
            <label>Indikator</label>
            <input type="text" id="indikator_edit" name="indikator" class="form-control" value="<?= $p->indikator; ?>" readonly>
          </div>

          <div class="form-group">
            <label>Tempat</label>
            <input type="text" id="tempat_edit" name="tempat" class="form-control" value="<?= $p->tempat; ?>" readonly>
          </div>

          <!-- <div class="form-group">
            <label>Status</label>
            <select name="select-status" id="select-status" class="form-control">
              <option value="belum_dilaksanakan">Belum Dilaksanakan</option>
              <option value="sudah_dilaksanakan">Sudah Dilaksanakan/Selesai</option>
              <option value="dibatalkan">Dibatalkan</option>
            </select>
          </div> -->

          <div class="form-group">
            <!-- <label>Status</label>
            <select name="status" class="form-control" id="status_edit">
              <option value="Belum Dilaksanakan" <?= $p->status == 'Belum Dilaksanakan' ? 'selected' : ''; ?>>Belum Dilaksanakan</option>
              <option value="Telah Dilaksanakan/Selesai" <?= $p->status == 'Sudah Dilaksanakan/Selesai' ? 'selected' : ''; ?>>Sudah Dilaksanakan/Selesai</option>
              <option value="Dibatalkan" <?= $p->status == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select> -->

            <select name="status" class="form-control" id="status_edit">
              <option value="Belum Dilaksanakan" <?= $p->status == 'Belum Dilaksanakan' ? 'selected' : ''; ?>>Belum Dilaksanakan</option>
              <option value="Sudah Dilaksanakan/Selesai" <?= $p->status == 'Sudah Dilaksanakan/Selesai' ? 'selected' : ''; ?>>Sudah Dilaksanakan/Selesai</option>
              <option value="Dibatalkan" <?= $p->status == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select>

          </div>
        <?php endforeach; ?>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="button" class="btn" style="background-color: #547792; color: white;"
            onclick="f_update_proker()">Simpan</button>
        </div>

      </div>
      <!-- </form> -->
    </div>
  </div>
</div>



<script>
  $(document).ready(function() {
    console.log("<?php echo $id_sekbid ?>");
    f_get_data();
  });

  function f_get_data() {

    var id_sekbid = "<?php echo $id_sekbid ?>";

    // console.log("f_get_data");
    $.ajax({
      type: 'POST',
      url: '<?php echo base_url("admin/proker/get_data_c") ?>',
      data: {
        id_sekbid
      },
      dataType: 'json',
      success: function(response) {
        console.log(response);

        if (response.length > 0) {
          var eTable = ``;
          var mNo = 1

          for (var i in response) {

            eTable +=
              `<tr style="cursor: pointer;">
                        <td class="text-center">` + mNo + `</td>
                        <td class="text-center">` + response[i].nama_kegiatan + `</td>
                        <td class="text-center">` + response[i].tanggal + `</td>
                        <td class="text-center">` + response[i].pelaksana + `</td>
                        <td class="text-center">` + response[i].indikator + `</td>
                        <td class="text-center">` + response[i].tempat + `</td>
                        <td class="text-center">` + response[i].status + `</td>
                        <td class="text-center">
                          <button style="background-color: #FFCF50;"
 class="btn btn-sm" onclick="f_open_edit(` + response[i].id_proker + `)">Edit Status</button>
                          <button class="btn btn-sm" style="background-color: #D84040; color: white;"
 onclick="f_hapus_proker(` + response[i].id_proker + `)">Hapus</button>
                        </td>
                </tr>   `;


            mNo++;
          }

        }

        $("#iTbProker").html(eTable);

        if ($.fn.DataTable.isDataTable('#tabelAnggota')) {
  $('#tabelAnggota').DataTable().destroy();
}

$('#tabelAnggota').DataTable({
  responsive: true,
  autoWidth: false,
  language: {
    lengthMenu: "Tampilkan _MENU_ data per halaman",
    zeroRecords: "Data tidak ditemukan",
    info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
    infoEmpty: "Tidak ada data tersedia",
    infoFiltered: "(difilter dari _MAX_ total data)",
    search: "Cari:",
    paginate: {
      first: "Pertama",
      last: "Terakhir",
      next: "Selanjutnya",
      previous: "Sebelumnya"
    }
  },
  columnDefs: [{
    targets: '_all',
    className: 'text-center'
  }]
});


      }
    });
  }

  function f_open_edit(id_proker) {
    $("#id_proker").val();

    $("#modal_edit").modal("show");
  }

  function f_hapus_proker(id_proker) {
    console.log(id_proker);
    // var id_j = $("#iID_JADWAL").val() ;
    Swal.fire({
      title: 'Apakah kamu yakin?',
      text: "Proker akan dihapus dari daftar ini.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          type: 'POST',
          url: '<?php echo base_url("admin/proker/f_hapus_proker_c") ?>',
          data: {
            id_proker
          },
          dataType: 'json',
          success: function(res) {
            if (res > 0) {
              Swal.fire(
                'Berhasil!',
                res.pesan,
                'success'
              );
              // table.ajax.reload();
              f_get_data();
            } else {
              Swal.fire(
                'Gagal!',
                res.pesan,
                'error'
              );
            }
          }
        });
      }
    });
  }

  function f_tambah_proker() {
    var id_sekbid = $("#id_sekbid").val();
    var nama_kegiatan = $("#nama_kegiatan").val();
    var tanggal = $("#tanggal").val();
    var pelaksana = $("#pelaksana").val();
    var indikator = $("#indikator").val();
    var tempat = $("#tempat").val();
    var status = $("#status").val();
    $.ajax({
      type: "POST",
      url: "<?php echo base_url('admin/proker/f_tambah_proker_c') ?>",
      data: {
        id_sekbid,
        nama_kegiatan,
        tanggal,
        pelaksana,
        indikator,
        tempat,
        status
      },
      dataType: 'json',
      success: function(response) {
        if (response.status == true) {
          $('#modal_tambah').modal('hide');
          f_get_data();
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Proker berhasil ditambahkan!'
          });

        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal menambahkan proker.'
          });
        }
      },
      error: function(xhr) {
        console.error(xhr.responseText);
      }
    });
  }

  function f_update_proker() {


    var id_proker = $("#id_proker_edit").val();
    var nama_kegiatan = $("#nama_kegiatan_edit").val();
    var tanggal = $("#tanggal_edit").val();
    var pelaksana = $("#pelaksana_edit").val();
    var indikator = $("#indikator_edit").val();
    var tempat = $("#tempat_edit").val();
    var status = $("#status_edit").val();

    console.log(id_proker, nama_kegiatan, tanggal, pelaksana, indikator, tempat, status)


    $.ajax({
      type: "POST",
      url: "<?php echo base_url('admin/proker/f_update_proker_c') ?>",
      dataType: 'json',
      data: {
        id_proker,
        nama_kegiatan,
        tanggal,
        pelaksana,
        indikator,
        tempat,
        status
      },

      success: function(response) {
        if (response.status == true) {
          $('#modal_edit').modal('hide');
          f_get_data(); // reload table
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Status proker berhasil diperbarui!'
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal memperbarui proker.'
          });
        }
      },
      error: function(xhr) {
        console.error(xhr.responseText);
        Swal.fire({
          icon: 'error',
          title: 'Kesalahan Server',
          text: 'Terjadi kesalahan saat menghubungi server.'
        });
      }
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